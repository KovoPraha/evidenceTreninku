"""Full HTTP/browser comparison on an explicitly owned Linux CI database; no production config."""
import gzip
import hashlib
import json
import os
import re
import shutil
import socket
import statistics
import subprocess
import tempfile
import time
from pathlib import Path

root = Path(__file__).resolve().parents[2]
base = os.environ.get("TRAINING_HISTORY_BASE_SHA", "")
if os.name == "nt" or not re.fullmatch(r"[0-9a-f]{40}", base):
    raise RuntimeError("Linux CI and an exact baseline commit required")
if os.environ.get("EVIDENCE_PERFORMANCE_CONFIRM") != "SYNTHETIC-ONLY":
    raise RuntimeError("Owned synthetic confirmation required")
runtime = Path(tempfile.mkdtemp(prefix="kis-training-history-"))
output = root / "output/training-history-ci-private"
safe = root / "output/training-history-ci-safe"
output.mkdir(parents=True, exist_ok=False)
safe.mkdir(parents=True, exist_ok=False)
(runtime / "sessions").mkdir()
(runtime / "metrics").mkdir()
(runtime / "screenshots").mkdir()
state = dict(runtime=str(runtime), datadir=os.environ["EVIDENCE_PERFORMANCE_DATADIR"],
             port=int(os.environ["EVIDENCE_MARIADB_SMOKE_PORT"]), http_port=18099, synthetic_only=True)
(output / "runtime.json").write_text(json.dumps(state))
routes = ["sprava_treninku.php", "sprava_vsech_treninku.php"]
originals = {p: (root / p).read_bytes() for p in routes}
baselines = {p: subprocess.check_output(["git", "show", base + ":" + p], cwd=root) for p in routes}
head = subprocess.check_output(["git", "rev-parse", "HEAD"], cwd=root, text=True).strip()
source = {p: hashlib.sha256((root / p).read_bytes()).hexdigest() for p in routes + ["includes/training_history_read.php"]}
server = None
sessions = set()
cleanup_ok = False
database_alias_created = False


def read(name):
    return json.loads((output / name).read_text())


def php(script, *args):
    subprocess.run(["php", "-d", "memory_limit=512M", "tests/Support/" + script, *map(str, args)], cwd=root, check=True)


def database_alias(remove=False):
    # A GitHub service forwards 127.0.0.1 to its bridge. Restrict the extra account
    # to the actual root connection's source IP and this one owned schema.
    code = r'''
    $argv=[__FILE__,'--library']; require 'tests/Support/FullHttpReadProfile.php';
    [$runtime,$admin]=fullHttpEnvironment($argvOutput);
    $host=substr(strrchr((string)$admin->query('SELECT USER()')->fetchColumn(),'@'),1);
    if (!filter_var($host,FILTER_VALIDATE_IP)) { throw new RuntimeException('Expected bridge IP'); }
    if ($host==='127.0.0.1') { exit; }
    if (!preg_match('/^http_[a-f0-9]{10}$/D',$runtime['web_user'])) { throw new RuntimeException('Unexpected owned user'); }
    $account=$admin->quote($runtime['web_user']).'@'.$admin->quote($host);
    if ($removeAlias) { $admin->exec('DROP USER IF EXISTS '.$account); }
    else { require 'config.php'; $admin->exec('CREATE USER '.$account.' IDENTIFIED BY '.$admin->quote(DB_PASS));
      $admin->exec('GRANT SELECT,INSERT,UPDATE,DELETE ON `'.$runtime['schema'].'`.* TO '.$account); }
    '''
    prefix = "$argvOutput=" + json.dumps(str(output)) + ";$removeAlias=" + ("true" if remove else "false") + ";"
    subprocess.run(["php", "-r", prefix + code], cwd=root, check=True)


def cli(session, *args):
    sessions.add(session)
    p = subprocess.run(["playwright-cli", "--session", session, *map(str, args)], cwd=root,
                       stdout=subprocess.PIPE, stderr=subprocess.STDOUT, text=True, timeout=300)
    # CLI logs may contain synthetic login arguments: retain privately, never upload or print them.
    with (runtime / "private-browser.log").open("a") as f:
        f.write(p.stdout)
    if p.returncode or "### Error" in p.stdout:
        raise RuntimeError("Browser CLI failed at " + args[0] + "; private output excluded from artifact")
    return p.stdout


def result(text):
    return json.JSONDecoder().raw_decode(text.split("### Result", 1)[1].lstrip())[0]


def snapshot(text):
    for name in re.findall(r"[^\s()]+\.ya?ml", text):
        p = root / name
        if p.is_file():
            return p.read_text()
    return text


def browser(variant, role):
    session = "training-history-ci-" + variant + "-" + role
    initial = snapshot(cli(session, "open", "http://127.0.0.1:18099/login.php", "--browser=chrome"))
    refs = {}
    for label in ["Jméno nebo e-mail", "Heslo"]:
        match = re.search(r'textbox "' + re.escape(label) + r'"[^\n]*\[ref=(e\d+)\]', initial)
        if not match:
            raise RuntimeError("Fresh login snapshot lacks " + label)
        refs[label] = match[1]
    button = re.search(r'button "Přihlásit se"[^\n]*\[ref=(e\d+)\]', initial)
    if not button:
        raise RuntimeError("Fresh login snapshot lacks submit")
    credential = read("credentials.json")[role]
    cli(session, "fill", refs["Jméno nebo e-mail"], credential["login"])
    cli(session, "fill", refs["Heslo"], credential["password"])
    cli(session, "click", button[1])
    cli(session, "snapshot")
    cases = [c for c in read("matrix.json") if c["id"] in ["sprava_treninku.php-all", "sprava_vsech_treninku.php-all", "rich-empty"]]
    assert len(cases) == 3
    template = (root / "tests/Support/FullHttpBrowserProfile.js").read_text()
    template = template.replace("JSON.parse('__P11_CONFIG__')", json.dumps(dict(role=role, base_url="http://127.0.0.1:18099", cases=cases)))
    template = template.replace("errors.push(m.text())", "errors.push(JSON.stringify({message:m.text(),url:m.location().url}))")
    template = template.replace("  const context =", "  await page.setViewportSize({width:1036,height:703});\n  const context =", 1)
    script = runtime / (session + ".js")
    script.write_text(template)
    report = result(cli(session, "run-code", "--filename=" + str(script)))
    assert report["complete"] and len(report["cases"]) == 3 and all(len(c["samples"]) == 13 for c in report["cases"])

    failed_samples = [(c["id"], s) for c in report["cases"] for s in c["samples"]
                      if s["console_errors"] or s["failed_requests"]]
    if failed_samples:
        # Keep credentials, query strings, full console text and fixture contents private.
        from urllib.parse import urlsplit
        def resource(raw):
            parsed = urlsplit(raw)
            path = parsed.path if re.fullmatch(r"/[A-Za-z0-9_./-]+", parsed.path) else "<redacted>"
            return dict(host=parsed.hostname, path=path)
        diagnostics = []
        for case_id, sample in failed_samples:
            errors = []
            for raw in sample["console_errors"]:
                try:
                    error = json.loads(raw)
                except (ValueError, TypeError):
                    error = dict(message=str(raw), url="")
                errors.append(dict(resource=resource(error.get("url", "")),
                    kinds=re.findall(r"status of [0-9]{3}|net::ERR_[A-Z_]+|ReferenceError|TypeError|SyntaxError|not defined",
                                     error.get("message", ""))))
            failures = [dict(resource=resource(f["url"]),
                kinds=re.findall(r"net::ERR_[A-Z_]+", f.get("error", ""))) for f in sample["failed_requests"]]
            diagnostics.append(dict(case=case_id, cache=sample["cache"], errors=errors, failures=failures))
        evidence = dict(variant=variant, browser_failures=diagnostics)
        (safe / f"browser-failures-{variant}.json").write_text(json.dumps(evidence))
        print(json.dumps(evidence), flush=True)

    assert all(not s["console_errors"] and not s["failed_requests"] for c in report["cases"] for s in c["samples"])
    (output / f"browser-{role}-{variant}.json").write_text(json.dumps(report))
    if variant == "after":
        interaction = result(cli(session, "run-code", r"""async (page) => {
          await page.goto('http://127.0.0.1:18099/sprava_vsech_treninku.php?team_id=1&trenere%5B0%5D=7');
          const rows = () => page.locator('tr.collapse[id^="detail"]').evaluateAll(nodes => nodes.map(n => n.id));
          const first = await rows();
          await page.getByRole('navigation', {name:'Stránkování tréninků'}).getByRole('link', {name:'Další',exact:true}).click();
          const second = await rows();
          const url = new URL(page.url());
          if (first.length !== 25 || second.length !== 25 || second.some(id => first.includes(id)) || url.searchParams.get('history_page') !== '2'
              || url.searchParams.get('team_id') !== '1' || url.searchParams.get('trenere[0]') !== '7') throw new Error('Pagination/filter regression');
          await page.locator('#searchBox').fill('NoSuchHistoryNeedle');
          await page.locator('#searchBox').press('Enter');
          await page.waitForLoadState('load');
          if ((await rows()).length !== 0 || new URL(page.url()).searchParams.has('history_page')) throw new Error('Search must reset page');
          return {complete:true,page_rows:25,no_overlap:true,filters_preserved:true,search_reset:true};
        }"""))
        assert interaction["complete"]
        (output / "browser-interactions.json").write_text(json.dumps(interaction))
    cli(session, "close")
    sessions.remove(session)


def start_server(instrument=False):
    global server
    args = ["php", "-d", "memory_limit=512M", "-d", "date.timezone=Europe/Prague", "-d", "display_errors=1",
            "-d", "session.save_path=" + str(runtime / "sessions")]
    if instrument:
        args += ["-d", "auto_prepend_file=" + str(root / "tests/Support/FullHttpReadInstrument.php")]
    # Chrome's implicit favicon request must be served by both fixture variants.
    # This keeps console/network checks strict without changing measured routes.
    router = runtime / "fixture-router.php"
    router.write_text("""<?php
if (parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) === '/favicon.ico') {
    header('Content-Type: image/png');
    header('Cache-Control: public, max-age=3600');
    readfile($_SERVER['DOCUMENT_ROOT'] . '/assets/kovo-praha-logo.png');
    return true;
}
return false;
""")
    args += ["-S", "127.0.0.1:18099", "-t", str(root), str(router)]
    env = os.environ | {"P11_HTTP_METRICS": str(runtime / "metrics")}
    log = (runtime / "private-http.log").open("ab")
    server = subprocess.Popen(args, cwd=root, env=env, stdout=log, stderr=log)
    log.close()
    for _ in range(100):
        try:
            with socket.create_connection(("127.0.0.1", 18099), timeout=.2):
                return
        except OSError:
            if server.poll() is not None:
                raise RuntimeError("Owned PHP server failed")
            time.sleep(.1)
    raise RuntimeError("Owned PHP server unavailable")


def stop_server():
    global server
    if server:
        server.terminate()
        server.wait(timeout=15)
        server = None


try:
    php("FullHttpReadFixture.php", "--setup", output)
    database_alias()
    database_alias_created = True
    php("TrainingHistoryHttpProfile.php", output, "prepare")
    for variant in ["before", "after"]:
        for p in routes:
            (root / p).write_bytes((baselines if variant == "before" else originals)[p])
        start_server()
        if variant == "before":
            php("FullHttpReadProfile.php", "--login", output)
        php("TrainingHistoryHttpProfile.php", output, variant)
        browser(variant, "sports_lead")
        stop_server()
    summary = dict(complete=True, baseline_sha=base, optimized_sha=head, source_sha256=source, cases=[])
    before, after = read("history-http-before.json"), read("history-http-after.json")
    assert before["complete"] and after["complete"] and before["data_unchanged"] and after["data_unchanged"]
    for left, right in zip(before["cases"], after["cases"]):
        if left["status"] == 200:
            summary["cases"].append(dict(id=left["id"], before_median_ms=statistics.median(s["total_ms"] for s in left["samples"]),
                after_median_ms=statistics.median(s["total_ms"] for s in right["samples"]),
                before_bytes=left["samples"][0]["bytes"], after_bytes=right["samples"][0]["bytes"]))
    for name in ["history-http-before.json","history-http-after.json","browser-sports_lead-before.json","browser-sports_lead-after.json","browser-interactions.json"]:
        (safe / (name + ".gz")).write_bytes(gzip.compress((output / name).read_bytes(), mtime=0))
    (safe / "integrated-summary.json").write_text(json.dumps(summary, indent=2))
    print(json.dumps(summary["cases"]))
finally:
    stop_server()
    for p in routes:
        (root / p).write_bytes(originals[p])
    for session in list(sessions):
        try:
            cli(session, "close")
        except Exception:
            pass
    if (root / "config.php").exists():
        if database_alias_created:
            database_alias(remove=True)
            database_alias_created = False
        php("FullHttpReadCleanup.php", output)
        cleanup_ok = True
    (safe / "runner-cleanup.json").write_text(json.dumps(dict(owned_fixture_cleanup=cleanup_ok,
        php_server_stopped=server is None, routes_restored=all((root / p).read_bytes() == originals[p] for p in routes),
        bridge_account_removed=not database_alias_created, private_artifacts_excluded=True)))
