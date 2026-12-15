"use strict";

// Run with node tests/Support/KisWidgetScriptableRequest.cjs.
// A copying getter models a native dictionary bridge, not the physical iOS runtime.
const assert = require("node:assert/strict");
const fs = require("node:fs");
const path = require("node:path");
const vm = require("node:vm");

const source = fs.readFileSync(path.join(__dirname, "../../assets/widgets/ios/KIS-Widget.js"), "utf8");
const requests = [];
let response = { statusCode: 200, body: "{}" };
class NativeRequest {
  constructor(url) {
    this.url = url;
    this.method = "GET";
    this._headers = {};
    this.assignments = 0;
  }
  get headers() { return { ...this._headers }; }
  set headers(value) {
    this.assignments++;
    this._headers = { ...value };
  }
  async loadString() {
    requests.push(this);
    this.response = { statusCode: response.statusCode };
    return response.body;
  }
}
class Color {
  static dynamic() {}
  static white() {}
}
const context = vm.createContext({
  Request: NativeRequest, Color, config: {}, Script: { complete() {} },
});
const credential = "a".repeat(32) + "." + "b".repeat(64);

(async () => {
  // Execute the entire script with app/widget mode disabled, expose only request().
  const request = await vm.runInContext("(async () => {\n" + source + "\nreturn request;\n})()", context);
  const check = (action, method, expectedHeaders, expectedBody) => {
    const req = requests.at(-1);
    assert.equal(req.url, "https://kis.kovopraha.cz/booking/widget_api.php?action=" + action);
    assert.equal(req.method, method);
    assert.deepEqual(req.headers, expectedHeaders);
    assert.equal(req.body, expectedBody);
    assert.equal(req.assignments, 1);
    assert.equal(req.timeoutInterval, 5);
    assert.equal(req.onRedirect(), null);
  };
  const accept = { Accept: "application/json" };
  const auth = { ...accept, Authorization: "Bearer " + credential };
  const json = { "Content-Type": "application/json" };

  response = { statusCode: 201, body: '{"code":"123456"}' };
  assert.equal((await request("pair", "", { platform: "ios" })).code, "123456");
  check("pair", "POST", { ...accept, ...json }, '{"platform":"ios"}');

  response = { statusCode: 200, body: '{"paired":true}' };
  assert.equal((await request("status", credential)).paired, true);
  check("status", "GET", auth, undefined);

  await request("dashboard&mode=calendar&events=5&messages=3", credential);
  check("dashboard&mode=calendar&events=5&messages=3", "GET", auth, undefined);

  const payload = { id: 42, response: "maybe", revision: "c".repeat(64) };
  await request("rsvp", credential, payload);
  check("rsvp", "POST", { ...auth, ...json }, JSON.stringify(payload));

  response = { statusCode: 415, body: '{"error":"Nepodporovaný formát požadavku."}' };
  await assert.rejects(request("pair", "", { platform: "ios" }),
    (error) => error.status === 415 && error.message === "Nepodporovaný formát požadavku.");
  response = { statusCode: 401, body: '{"error":"Připojte widget k účtu KIS."}' };
  await assert.rejects(request("status", credential), (error) => error.status === 401);
  assert.equal(requests.length, 6, "no automatic retries");
  console.log("PASS: pair, status, dashboard, RSVP, 415 and 401; no retries/redirects");
})().catch(error => { console.error(error); process.exitCode = 1; });
