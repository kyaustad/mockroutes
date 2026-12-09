"""Download and cache the public FieldRoutes API documentation locally.

Sources:
  * https://fieldroutes.dev/resources/swagger.js        -> reference/swagger.json
  * https://knowledgebase.fieldroutes.com/llms.txt      -> reference/llms.txt
  * every /apidocs/*.md article listed in llms.txt      -> reference/kb/<slug>.md

Usage:
  python scripts/fetch_docs.py            # only fetch files that are missing
  python scripts/fetch_docs.py --refresh  # re-download everything

Standard library only. The mock server reads reference/swagger.json at startup,
so the docs never need to be scraped at request time.
"""
from __future__ import annotations

import argparse
import json
import re
import sys
import time
import urllib.request
from datetime import datetime, timezone
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
REF = ROOT / "reference"
KB = REF / "kb"
UA = "mockroutes-doc-cache/1.0"
SWAGGER_URL = "https://fieldroutes.dev/resources/swagger.js"
LLMS_URL = "https://knowledgebase.fieldroutes.com/llms.txt"


def get(url: str) -> bytes:
    req = urllib.request.Request(url, headers={"User-Agent": UA})
    with urllib.request.urlopen(req, timeout=60) as r:
        return r.read()


def fetch_swagger(refresh: bool) -> None:
    out = REF / "swagger.json"
    if out.exists() and not refresh:
        print(f"skip {out.name} (cached)")
        return
    text = get(SWAGGER_URL).decode("utf-8")
    body = text[text.index("=") + 1 :].strip().rstrip(";")
    spec = json.loads(body)
    out.write_text(json.dumps(spec, indent=1), encoding="utf-8")
    print(f"wrote {out.name}: {len(spec['paths'])} paths, {len(spec['definitions'])} definitions")


def fetch_kb(refresh: bool, delay: float) -> None:
    llms = REF / "llms.txt"
    if refresh or not llms.exists():
        llms.write_bytes(get(LLMS_URL))
    urls = re.findall(r"\((https://knowledgebase\.fieldroutes\.com/apidocs/[^)]+\.md)\)", llms.read_text(encoding="utf-8"))
    print(f"{len(urls)} API articles listed")
    fetched = 0
    for url in urls:
        out = KB / url.rsplit("/", 1)[1]
        if out.exists() and not refresh:
            continue
        try:
            out.write_bytes(get(url))
            fetched += 1
            time.sleep(delay)
        except Exception as e:  # keep going; report at the end
            print(f"  failed {url}: {e}", file=sys.stderr)
    print(f"fetched {fetched} articles into {KB.relative_to(ROOT)}")


def main() -> None:
    ap = argparse.ArgumentParser()
    ap.add_argument("--refresh", action="store_true", help="re-download even if cached")
    ap.add_argument("--delay", type=float, default=0.2, help="seconds between KB requests")
    a = ap.parse_args()
    REF.mkdir(exist_ok=True)
    KB.mkdir(exist_ok=True)
    fetch_swagger(a.refresh)
    fetch_kb(a.refresh, a.delay)
    (REF / "FETCHED_AT").write_text(datetime.now(timezone.utc).isoformat() + "\n")


if __name__ == "__main__":
    main()
