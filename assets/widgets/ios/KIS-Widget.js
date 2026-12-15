// Variables used by Scriptable.
// icon-color: blue; icon-glyph: bicycle;
const base = "https://kis.kovopraha.cz";
const settingsUrl = base + "/booking/widgety.php";
const key = "cz.kovopraha.kis.widgets.v1.";
const colors = {
  background: Color.dynamic(new Color("#F3F7FC"), new Color("#172333")),
  text: Color.dynamic(new Color("#13263B"), Color.white()),
  secondary: Color.dynamic(new Color("#43566D"), new Color("#B8C7D9")),
  accent: Color.dynamic(new Color("#0D5594"), new Color("#92C5FD")),
  success: Color.dynamic(new Color("#196546"), new Color("#7DD9AB")),
};

function load(name) {
  const item = key + name;
  return Keychain.contains(item) ? Keychain.get(item) : "";
}

function store(name, value) {
  if (value) Keychain.set(key + name, value);
  else if (Keychain.contains(key + name)) Keychain.remove(key + name);
}

function localObject(name) {
  try {
    return JSON.parse(load(name)) || null;
  } catch {
    return null;
  }
}

function trustedLink(url) {
  return typeof url === "string" && url.startsWith(base + "/booking/") ? url : settingsUrl;
}

async function request(action, credential, payload) {
  const req = new Request(base + "/booking/widget_api.php?action=" + action);
  req.timeoutInterval = 5;
  req.onRedirect = () => null;
  // Scriptable bridges Request.headers to a native dictionary. Build it in JS
  // and assign once; mutating a value returned by the getter may not persist.
  const headers = { Accept: "application/json" };
  if (credential) headers.Authorization = "Bearer " + credential;
  if (payload) {
    req.method = "POST";
    headers["Content-Type"] = "application/json";
    req.body = JSON.stringify(payload);
  }
  req.headers = headers;
  const raw = await req.loadString();
  const status = req.response.statusCode;
  let json;
  try {
    json = JSON.parse(raw);
  } catch {
    json = {};
  }
  if (status < 200 || status >= 300) {
    const error = new Error(json.error || "KIS nyní neodpovídá.");
    error.status = status;
    throw error;
  }
  return json;
}

function readOptions() {
  const [candidate, events, messages, profile] = String(args.widgetParameter || "").toLowerCase().trim().split(",");
  const valid = ["calendar", "messages", "overview"];
  const count = (value, fallback) => /^[1-5]$/.test(value || "") ? Number(value) : fallback;
  return {
    mode: valid.includes(candidate) ? candidate : "calendar",
    events: count(events, 5),
    messages: count(messages, 3),
    profile: /^[1-5]$/.test(profile || "") ? profile : "1",
  };
}

async function dialog(title, message, actions = ["OK"], cancel = "") {
  const alert = new Alert();
  alert.title = title;
  alert.message = message;
  for (const action of actions) alert.addAction(action);
  if (cancel) alert.addCancelAction(cancel);
  return alert.presentAlert();
}

function clearSnapshots(profile) {
  for (const mode of ["calendar", "messages", "overview"]) store("cache." + profile + "." + mode, "");
}

async function connect() {
  let pending = localObject("pending");
  if (pending && pending.expires_at * 1000 > Date.now()) {
    const choice = await dialog("Párování KIS", "Kód zařízení: " + pending.code, [
      "Dokončit párování", "Otevřít KIS s tímto kódem",
    ], "Zavřít");
    if (choice === 0) {
      const current = await request("status", pending.credential);
      if (current.paired) {
        clearSnapshots(pending.profile);
        store("credential." + pending.profile, pending.credential);
        store("name." + pending.profile, current.profile || "");
        store("pending", "");
        await dialog("Zařízení připojeno", "Na ploše přidejte widget Scriptable a vyberte skript KIS Widget.");
      } else {
        await dialog("Čeká na potvrzení", "Zadejte kód na schvalovací stránce KIS a poté znovu spusťte tento skript.");
      }
    } else if (choice === 1) {
      Safari.open(trustedLink(pending.approval_url));
    }
    return;
  }
  const profiles = ["1", "2", "3", "4", "5"];
  const choiceOfProfile = await dialog("Profil widgetu", "První widget použije profil 1, další profil nastavíte parametrem.",
    profiles.map(profile => "Profil " + profile + (load("name." + profile) ? " · " + load("name." + profile) : "")), "Zavřít");
  if (choiceOfProfile < 0) return;
  pending = await request("pair", "", { platform: "ios" });
  pending.profile = profiles[choiceOfProfile];
  store("pending", JSON.stringify(pending));
  const choice = await dialog("Kód pro KIS: " + pending.code,
    "Kód potvrďte v KIS. Pak se vraťte do Scriptable a spusťte skript znovu.",
    ["Otevřít KIS"], "Později");
  if (choice === 0) Safari.open(trustedLink(pending.approval_url));
}

function label(stack, value, size, color, bold = false) {
  const line = stack.addText(String(value));
  line.font = bold ? Font.boldSystemFont(size) : Font.systemFont(size);
  line.textColor = color;
  line.lineLimit = 1;
  return line;
}

function clubDate(value, withTime) {
  const data = String(value || "");
  const date = data.slice(0, 10).split("-");
  if (date.length !== 3) return "";
  return Number(date[2]) + ". " + Number(date[1]) + "." +
    (withTime && data.includes("T") ? "  " + data.slice(11, 16) : "");
}

function statusText(status, type) {
  return ({
    going: "Budu",
    not_going: "Nebudu",
    maybe: "Nevím",
    confirmed: "Přihlášeno",
    waitlisted: "Čeká na místo",
    payment_pending: "Čeká na úhradu",
  })[status] || (type === "race" ? "Detail závodu" : "Bez odpovědi");
}

function eventRow(widget, event, withControls, small, device) {
  label(widget, event.title, small ? 15 : 14, colors.text, true).url = trustedLink(event.url);
  const meta = [clubDate(event.starts_at, true), event.type === "race" ? "Závod" : "Trénink", event.place];
  label(widget, meta.filter(Boolean).join(" · "), 11, colors.secondary);
  label(widget, statusText(event.status, event.type), 11,
    event.status === "going" ? colors.success : colors.accent, true);
  if (withControls && typeof widget.addStack === "function" && event.revision) {
    const row = widget.addStack();
    row.spacing = 6;
    if (typeof row.addButton === "function") {
      for (const response of event.actions || []) {
        const name = statusText(response, event.type) + (response === event.status ? " ✓" : "");
        row.addButton(name, { id: [event.id, response, event.revision, device].join(":") });
      }
    }
  }
}

async function widgetContent(options) {
  const widget = new ListWidget();
  widget.backgroundColor = colors.background;
  widget.setPadding(11, 12, 11, 12);
  widget.url = settingsUrl;
  widget.refreshAfterDate = new Date(Date.now() + 30 * 60 * 1000);

  const family = config.widgetFamily || "medium";
  const small = family === "small";
  const large = /^(large|extraLarge|extraLargePortrait)$/.test(family);
  const headline = { calendar: "Kalendář KIS", messages: "Zprávy KIS", overview: "Přehled KIS" }[options.mode];
  label(widget, headline, 13, colors.accent, true);
  widget.addSpacer(4);

  const credential = load("credential." + options.profile);
  if (!credential) {
    label(widget, "Připojte widget", 15, colors.text, true);
    label(widget, "Spusťte skript v Scriptable.", 11, colors.secondary);
    if (typeof URLScheme !== "undefined") widget.url = URLScheme.forRunningScript();
    return widget;
  }
  // An accessory snapshot could disclose private event information on a locked screen.
  if (/^accessory/.test(family)) {
    label(widget, "Otevřít KIS", 12, colors.text);
    return widget;
  }

  const device = credential.split(".")[0];
  const cache = "cache." + options.profile + "." + options.mode;
  const fetchDashboard = () => request("dashboard&mode=" + options.mode + "&events=" + options.events +
    "&messages=" + options.messages, credential);
  let snapshot = null;
  let feedback = "";
  let stale = false;
  try {
    const action = args.widgetAction && String(args.widgetAction.id || "");
    const match = action && /^([1-9][0-9]*):(going|not_going|maybe):([a-f0-9]{64}):([a-f0-9]{32})$/.exec(action);
    if (match && match[4] === device) {
      try {
        await request("rsvp", credential, { id: Number(match[1]), response: match[2], revision: match[3] });
        feedback = "Účast uložena";
      } catch (error) {
        if (error.status === 401 || error.status === 403) throw error;
        if (error.status !== 409) throw error;
        feedback = error.message;
      }
    }
    snapshot = await fetchDashboard();
    store(cache, JSON.stringify(snapshot));
  } catch (error) {
    if (error.status === 401 || error.status === 403) {
      clearSnapshots(options.profile);
      if (error.status === 401) {
        store("credential." + options.profile, "");
        store("name." + options.profile, "");
        label(widget, "Připojení je neplatné", 14, colors.text, true);
        label(widget, "Otevřete skript a spárujte jej.", 11, colors.secondary);
        widget.url = URLScheme.forRunningScript();
      } else {
        label(widget, "Widgety teď nejsou dostupné", 13, colors.text, true);
      }
      return widget;
    }
    stale = true;
    const previous = localObject(cache);
    const age = previous ? Date.now() - Date.parse(previous.generated_at) : Infinity;
    if (age >= 0 && age < 6 * 3600000) snapshot = previous;
    if (!feedback) feedback = args.widgetAction ? "Zápis se nepodařilo ověřit" : "Obnova se nezdařila";
  }

  if (!snapshot) {
    label(widget, feedback || "Termíny nejsou dostupné", 12, colors.text);
    return widget;
  }
  if (snapshot.profile && options.mode !== "messages") label(widget, snapshot.profile, 10, colors.secondary);
  const eventLimit = small ? 1 : (large ? (options.mode === "overview" ? 3 : 5) : (options.mode === "overview" ? 1 : 2));
  const messageLimit = small ? 1 : (large ? (options.mode === "overview" ? 2 : 5) : (options.mode === "overview" ? 1 : 3));
  const events = (snapshot.events || []).slice(0, Math.min(options.events, eventLimit));
  const messages = (snapshot.messages || []).slice(0, small && options.mode === "overview" && events.length
    ? 0 : Math.min(options.messages, messageLimit));
  widget.url = trustedLink(small && (events[0] || messages[0]) ? (events[0] || messages[0]).url :
    (options.mode === "messages" ? snapshot.messages_url : snapshot.calendar_url));
  for (const [index, event] of events.entries()) {
    widget.addSpacer(4);
    eventRow(widget, event, index === 0 && !small && !stale && event.type === "training", small, device);
  }
  if (options.mode !== "messages" && !events.length)
    label(widget, "Žádné nadcházející termíny", 12, colors.secondary);
  for (const message of messages) {
    widget.addSpacer(4);
    label(widget, (message.unread === true ? "● " : "") + message.title, 13, colors.text, true).url = trustedLink(message.url);
    label(widget, clubDate(message.date, false), 10, colors.secondary);
    if (large && options.mode === "messages" && messages[0] === message && message.preview) {
      label(widget, message.preview, 11, colors.secondary);
    }
  }
  if (options.mode === "messages" && !messages.length) label(widget, "Žádné zprávy", 12, colors.secondary);
  if (feedback) {
    widget.addSpacer(4);
    label(widget, stale ? "Bez obnovy · " + clubDate(snapshot.generated_at, true) : feedback, 10, colors.accent);
  }
  return widget;
}

if (config.runsInWidget) {
  Script.setWidget(await widgetContent(readOptions()));
} else if (config.runsInApp) {
  try {
    if (["1", "2", "3", "4", "5"].some(profile => load("credential." + profile)) && !load("pending")) {
      const selected = await dialog("KIS Widget",
        "Pro druhý profil vyplňte v nastavení widgetu např. calendar,5,3,2. Režimy jsou calendar, messages a overview.",
        ["Náhled widgetu", "Správa zařízení v KIS", "Připojit jiný profil"], "Zavřít");
      if (selected === 0) await (await widgetContent(readOptions())).presentMedium();
      if (selected === 1) Safari.open(settingsUrl);
      if (selected === 2) await connect();
    } else {
      await connect();
    }
  } catch (error) {
    if (error.status === 401) store("pending", "");
    await dialog("KIS Widget", error.message || "KIS nyní neodpovídá.");
  }
}
Script.complete();
