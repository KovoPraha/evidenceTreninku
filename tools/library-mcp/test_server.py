"""Offline Streamable HTTP contract test. No production service or real OAuth account."""

import json
import os
import unittest
from unittest.mock import patch

import httpx
from fastmcp.server.auth import AccessToken

import server

ORIGIN = "https://mcp.example.test"
SETTINGS = {
    "KIS_MCP_ORIGIN": ORIGIN,
    "KIS_CHATGPT_CALLBACK": "https://chatgpt.com/connector/oauth/synthetic",
    "KIS_GITHUB_OWNER_ID": "123",
    "KIS_DRAFT_KEY": "c" * 64,
    "KIS_GITHUB_CLIENT_ID": "synthetic",
    "KIS_GITHUB_CLIENT_SECRET": "fake-secret-" * 5,
}
BLOCK = "KIS 1\nNázev: Zatáčky\nDisciplíny: MTB\nVěk: Kadeti\n---\n## Průjezd\nNácvik v zatáčce."


class Contract(unittest.IsolatedAsyncioTestCase):
    async def test_protocol(self):
        with patch.dict(os.environ, SETTINGS):
            service = server.build_server()
        app = service.http_app(path="/mcp", stateless_http=True, json_response=True)
        async with app.router.lifespan_context(app), httpx.AsyncClient(
            transport=httpx.ASGITransport(app=app), base_url=ORIGIN,
            headers={"Accept": "application/json, text/event-stream"},
        ) as client:
            async def rpc(method, params, subject="123"):
                data = {"jsonrpc": "2.0", "id": 1, "method": method, "params": params}
                token = AccessToken(token="test", client_id="test", scopes=["read:user"], claims={"sub": subject})
                with patch.object(service.auth, "verify_token", return_value=token):
                    r = await client.post("/mcp", headers={"Authorization": "Bearer test"}, json=data)
                    self.assertEqual(r.status_code, 200)
                    return r.json()["result"]

            self.assertEqual((await client.post("/mcp", json={})).status_code, 401)
            metadata = await client.get("/.well-known/oauth-authorization-server")
            self.assertEqual(metadata.json()["issuer"].rstrip("/"), ORIGIN)
            hello = await rpc("initialize", {"protocolVersion": "2025-06-18", "capabilities": {},
                                               "clientInfo": {"name": "local", "version": "1"}})
            self.assertIn("tools", hello["capabilities"])
            self.assertIn("registration_endpoint", metadata.json())
            protected = await client.get("/.well-known/oauth-protected-resource/mcp")
            self.assertEqual(protected.json()["resource"].rstrip("/"), ORIGIN + "/mcp")
            tools = (await rpc("tools/list", {}))["tools"]
            self.assertEqual([t["name"] for t in tools], ["create_library_draft"])
            self.assertFalse(tools[0]["annotations"]["readOnlyHint"])
            args = {"name": tools[0]["name"], "arguments": {"block": BLOCK}}
            with patch.object(server, "submit", return_value={"draft_id": 7, "edit_url": "test"}) as submit:
                self.assertTrue((await rpc("tools/call", args, "999"))["isError"])
                self.assertTrue((await rpc("tools/call", {**args, "arguments": {"block": BLOCK, "publish": True}}))["isError"])
                submit.assert_not_called()
                reply = await rpc("tools/call", args)
                self.assertFalse(reply["isError"])
                submit.assert_awaited_once_with(BLOCK, SETTINGS["KIS_DRAFT_KEY"])

    async def test_transport(self):
        sent = []

        async def handler(request):
            sent.append(json.loads(request.content))
            self.assertEqual(str(request.url), server.EDITOR + "?intake=mcp")
            return httpx.Response(200, json={"draft_id": 12, "url": "https://invalid.example/"})

        factory = httpx.AsyncClient
        with patch.object(httpx, "AsyncClient", side_effect=lambda **kw: factory(transport=httpx.MockTransport(handler), **kw)):
            for block in (BLOCK, BLOCK.replace("\n", "\r\n")):
                result = await server.submit(block, SETTINGS["KIS_DRAFT_KEY"])
                self.assertEqual(result["edit_url"], server.EDITOR + "?edit=12")
            self.assertEqual(sent[0], sent[1])
            self.assertEqual(set(sent[0]), {"request_id", "block"})

        for status in (200, 302, 400, 503):
            with patch.object(httpx.AsyncClient, "post", return_value=httpx.Response(status, json={"draft_id": False})):
                with self.assertRaises(server.ToolError):
                    await server.submit(BLOCK, SETTINGS["KIS_DRAFT_KEY"])


if __name__ == "__main__":
    unittest.main()
