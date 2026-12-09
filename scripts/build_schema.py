"""Build mockroutes' entity schema from the cached FieldRoutes docs.

Inputs  (see scripts/fetch_docs.py):
  reference/swagger.json   legacy Swagger 2.0 spec from fieldroutes.dev
  reference/kb/*.md        current Knowledge Base articles (Oct 2026, API 10.6)

Output:
  src/schema.json          consumed by the PHP server at runtime

For every entity we record:
  pk            primary key field returned in records (e.g. typeID for serviceType)
  idsKey        key of the ID array in a search response (serviceTypeIDs)
  getParam      ID list parameter for /get (typeIDs)  <- differs from idsKey on purpose
  plural        property holding records in get / includeData (serviceTypes)
  fields        ordered {name: type} of the record data model
  actions       {action: [param names]} as documented
Swagger is the base; KB tables add newer fields/params (statusText, autoSchedule...).
"""
from __future__ import annotations

import json
import re
from collections import Counter, OrderedDict
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
REF = ROOT / "reference"
OUT = ROOT / "src" / "schema.json"

TYPE_WORDS = {
    "int", "integer", "string", "datetime", "date", "time", "decimal", "double", "float",
    "number", "array", "object", "bool", "boolean", "array<int>", "int|array", "int\\|array",
    "array<object>", "array<string>", "json", "text", "float|null", "int|null", "string|null",
}
# Headings after which KB tables stop describing the base record.
STOP_HEADINGS = re.compile(r"error|example|commission|nested|response|request|add-?on|precedence", re.I)
# Entities the KB documents only as meta endpoints.
SKIP = {"documentation"}


def norm_type(t: str) -> str:
    t = t.strip().strip("`").lower().replace("\\", "")
    if t in ("integer", "int", "int32"):
        return "int"
    if t in ("number", "float", "double", "decimal"):
        return "decimal"
    if t.startswith("array") or t == "int|array":
        return "array"
    if t in ("bool", "boolean"):
        return "int"  # FR returns 0/1, never true/false
    if t in ("date", "datetime", "time", "object"):
        return t
    return "string"


def plural(entity: str) -> str:
    if entity.endswith("y") and not entity.endswith(("ay", "ey", "oy")):
        return entity[:-1] + "ies"
    if entity.endswith("s"):
        return entity + "es"
    return entity + "s"


def from_swagger() -> dict:
    spec = json.loads((REF / "swagger.json").read_text(encoding="utf-8"))
    defs = spec["definitions"]
    ents: dict = {}
    for path, ops in spec["paths"].items():
        _, ent, action = path.split("/")
        op = next(iter(ops.values()))
        e = ents.setdefault(ent, {"actions": OrderedDict(), "fields": OrderedDict()})
        a = "[id]" if action == "[id]" else action
        e["actions"][a] = [p["name"] for p in op.get("parameters", [])]
    for ent, e in ents.items():
        d = defs.get(ent, {}).get("properties", {})
        for name, prop in d.items():
            e["fields"][name] = norm_type(prop.get("type", "string"))
        pk = next(iter(d), ent + "ID")
        if pk.endswith("IDs"):  # swagger bugs: contractIDs / regionIDs / taskIDs
            pk = pk[:-1]
        e["pk"] = pk
        sr = defs.get(ent + "SearchResponse", {}).get("properties", {})
        e["idsKey"] = next(iter(sr), ent + "IDs")
        get_params = e["actions"].get("get", [])
        e["getParam"] = get_params[0] if get_params else pk + "s"
    return ents


def kb_tables(md: str, data_model_only: bool):
    """Yield (name, type) rows from markdown tables shaped | `name` | type | ..."""
    section_ok = False
    for line in md.splitlines():
        if line.startswith("#"):
            h = line.lstrip("#").strip()
            if not data_model_only:
                section_ok = bool(re.search(r"request param|parameters", h, re.I))
            else:
                if re.search(r"data model", h, re.I):
                    section_ok = True
                elif line.startswith("## ") or STOP_HEADINGS.search(h):
                    section_ok = bool(re.search(r"data model|fields", h, re.I)) and section_ok
            continue
        if not section_ok or not line.startswith("| `"):
            continue
        cells = [c.strip() for c in line.strip().strip("|").split("|")]
        name = cells[0].strip("`").split("`")[0].strip()
        if len(cells) < 2 or not re.fullmatch(r"[A-Za-z][A-Za-z0-9_]*", name):
            continue
        typ = cells[1].strip("`").lower().replace("\\", "")
        if typ in TYPE_WORDS or typ.split("|")[0] in TYPE_WORDS:
            yield name, norm_type(typ)


def kb_entity(md: str):
    hits = re.findall(r"/api/([a-zA-Z]+)/([a-zA-Z\[\]]+)", md)
    if not hits:
        return None, None
    ent = Counter(h[0] for h in hits).most_common(1)[0][0]
    return ent, hits


def merge_kb(ents: dict) -> None:
    for f in sorted((REF / "kb").glob("*.md")):
        md = f.read_text(encoding="utf-8")
        ent, hits = kb_entity(md)
        if not ent or ent in SKIP:
            continue
        e = ents.setdefault(ent, {"actions": OrderedDict(), "fields": OrderedDict(),
                                  "pk": ent + "ID", "idsKey": ent + "IDs", "getParam": ent + "IDs"})
        e.setdefault("kbPages", []).append(f.stem)
        # Overview page: has a "Data Model" section.
        is_overview = bool(re.search(r"^##+ .*Data Model", md, re.M | re.I))
        if is_overview:
            for name, typ in kb_tables(md, data_model_only=True):
                e["fields"].setdefault(name, typ)
        # Action page: first POST line names the action.
        m = re.search(r"POST\s*\n?\s*[^\n/]*?/api/%s/([a-zA-Z\[\]]+)" % ent, md)
        if m and not is_overview:
            action = m.group(1)
            params = e["actions"].setdefault(action, [])
            for name, _ in kb_tables(md, data_model_only=False):
                if name not in params:
                    params.append(name)
        for _, action in hits:
            if _ == ent:
                e["actions"].setdefault(action, [])


def finalize(ents: dict) -> dict:
    out = OrderedDict()
    for ent in sorted(ents):
        e = ents[ent]
        if not e["fields"]:
            e["fields"][e["pk"]] = "int"
        if e["pk"] not in e["fields"]:
            e["fields"] = OrderedDict([(e["pk"], "int"), *e["fields"].items()])
        e["fields"][e["pk"]] = "int"
        e["plural"] = plural(ent)
        e["actions"] = OrderedDict((k, v) for k, v in e["actions"].items() if re.fullmatch(r"[a-zA-Z]+|\[id\]", k))
        out[ent] = OrderedDict(
            pk=e["pk"], idsKey=e["idsKey"], getParam=e["getParam"], plural=e["plural"],
            fields=e["fields"], actions=e["actions"], kbPages=e.get("kbPages", []),
        )
    return out


def main() -> None:
    ents = from_swagger()
    merge_kb(ents)
    schema = finalize(ents)
    OUT.parent.mkdir(exist_ok=True)
    OUT.write_text(json.dumps(schema, indent=1), encoding="utf-8")
    print(f"{len(schema)} entities -> {OUT.relative_to(ROOT)}")
    for k in ("customer", "subscription", "employee", "door", "office", "team", "payment", "serviceType"):
        s = schema[k]
        print(f"  {k}: pk={s['pk']} idsKey={s['idsKey']} getParam={s['getParam']} "
              f"fields={len(s['fields'])} actions={list(s['actions'])}")


if __name__ == "__main__":
    main()
