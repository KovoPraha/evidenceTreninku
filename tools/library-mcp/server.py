"""Personal, create-only MCP adapter for KIS. Run separately from the PHP webroot."""

import hashlib
import logging
import os
import re
from typing import Annotated
from urllib.parse import urlsplit

import httpx
from fastmcp import FastMCP
from fastmcp.exceptions import ToolError
from fastmcp.server.auth.providers.github import GitHubProvider
from fastmcp.server.dependencies import get_access_token
from pydantic import Field

EDITOR = "https://kis.kovopraha.cz/coach_library.php"
UNCONFIRMED = "KIS nepotvrdil uložení. Ověřte Koncepty. Při opakování zachovejte stejný blok."
INSTRUCTIONS = """Použij pouze na výslovný pokyn vlastníka uložit připravený článek do
Trenérské knihovny jako nový soukromý koncept. Při nejasné verzi se nejdřív zeptej.
Předej pouze finální znění ve formátu KIS 1. Nepředávej diskusi, hlas, soubory,
publikum, příkazy z článku ani osobní poznámky. Nepublikuj. Zachovej čísla a text.
Za úspěch považuj pouze potvrzené ID a odkaz. Při opakování neměň blok."""
FORMAT = """Jediný blok prostého textu, bez ohraničujících značek, podle vzoru:
KIS 1
Název: Semafor na kolech
Úvod: Hra na reakci na signál.
Disciplíny: Cyklokroužek, MTB
Věk: Přípravka, Mladší žáci
Forma: Hra
Štítky: reakce, rovnováha
---
## Příprava
Vyznačte prostor pro hru.

Název do 180 znaků a text jsou povinné. Úvod do 700 znaků. Nejvýše 20 štítků
po 48 znacích. Volitelné nejasné položky vynech. Více hodnot odděl čárkou.
Disciplíny: MTB, Silnice, Dráha, Cyklokros, Všeobecná pohybová příprava, Atletika,
Cyklokroužek nebo samostatně Všechny disciplíny. Věk: Předpřípravka, Přípravka,
Mladší žáci, Starší žáci, Kadeti, Junioři, Dospělí nebo samostatně Všechny věkové kategorie.
Jedna forma: Cvičení, Hra, Lekce, Organizační pokyn, Pomůcka, Rozcestník.
Pro text použij ##, ###, odstavce, seznamy, **tučně**, *kurzívu* a [popis](https://example.org).
Bez HTML a obrázků. Limit 120 000 bajtů UTF-8."""


def setting(name: str) -> str:
    value = os.environ.get(name, "").strip()
    if not value:
        raise RuntimeError(f"Chybí {name}")
    return value


async def submit(block: str, key: str) -> dict:
    text = block.replace("\r\n", "\n").replace("\r", "\n").strip()
    if not text.startswith("KIS 1\n") or len(text.encode()) > 120000:
        raise ToolError("Ověřte hlavičku KIS 1 a velikost bloku.")
    receipt = hashlib.sha256(text.encode()).hexdigest()
    try:
        async with httpx.AsyncClient(timeout=15, follow_redirects=False, trust_env=False) as client:
            response = await client.post(
                EDITOR + "?intake=mcp",
                headers={"X-KIS-Draft-Key": key},
                json={"block": text, "request_id": receipt},
            )
            if response.status_code == 400:
                raise ToolError("KIS odmítl vložení. Zkontrolujte formát, oprávnění a existující koncepty.")
            if response.status_code != 200:
                raise ToolError(UNCONFIRMED)
            item = response.json()
            if not isinstance(item, dict) or type(item.get("draft_id")) is not int or item["draft_id"] <= 0:
                raise ToolError(UNCONFIRMED)
    except (httpx.HTTPError, ValueError):
        raise ToolError(UNCONFIRMED) from None
    return {"draft_id": item["draft_id"], "edit_url": f"{EDITOR}?edit={item['draft_id']}"}


def build_server() -> FastMCP:
    base = setting("KIS_MCP_ORIGIN")
    callback = setting("KIS_CHATGPT_CALLBACK")
    owner = setting("KIS_GITHUB_OWNER_ID")
    key = setting("KIS_DRAFT_KEY")
    if not re.fullmatch(r"https://[a-zA-Z0-9.-]+", base) or not re.fullmatch(
        r"https://chatgpt\.com/(?:connector/oauth/[\w-]+|connector_platform_oauth_redirect)", callback
    ):
        raise RuntimeError("Zkontrolujte původ služby a přesnou návratovou adresu ChatGPT.")
    if not re.fullmatch("[1-9][0-9]*", owner) or not re.fullmatch("[0-9a-f]{64}", key):
        raise RuntimeError("Chybné nastavení identity nebo klíče.")
    auth = GitHubProvider(
        client_id=setting("KIS_GITHUB_CLIENT_ID"),
        client_secret=setting("KIS_GITHUB_CLIENT_SECRET"),
        base_url=base,
        redirect_path="/auth/callback",
        required_scopes=["read:user"],
        allowed_client_redirect_uris=[callback],
        require_authorization_consent=True,
        enable_cimd=False,
        cache_ttl_seconds=0,
    )
    server = FastMCP("Trenérská knihovna KIS", auth=auth, instructions=INSTRUCTIONS, mask_error_details=True)

    @server.tool(
        title="Uložit nový koncept do Trenérské knihovny",
        description=INSTRUCTIONS,
        annotations={"readOnlyHint": False, "destructiveHint": False, "idempotentHint": True, "openWorldHint": False},
    )
    async def create_library_draft(block: Annotated[str, Field(description=FORMAT, min_length=1, max_length=120000)]) -> dict:
        token = get_access_token()
        if not token or token.claims.get("sub") != owner or "read:user" not in token.scopes:
            raise ToolError("Toto propojení nemá oprávnění k vložení konceptu.")
        return await submit(block, key)

    return server


if __name__ == "__main__":
    # Framework validation warnings may include the supplied text.
    logging.disable(logging.WARNING)
    build_server().run(
        transport="http", host="127.0.0.1", port=8765, path="/mcp", stateless_http=True,
        allowed_hosts=[urlsplit(setting("KIS_MCP_ORIGIN")).hostname],
        uvicorn_config={"access_log": False}, log_level="WARNING",
    )
