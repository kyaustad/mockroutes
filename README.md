# mockroutes

A local mock of the **FieldRoutes (PestRoutes) API** — PHP 8.3 + SQLite, no framework, no
dependencies. Point any FieldRoutes integration at it instead of a real company subdomain
and develop without a real API key (which FieldRoutes only issues through a support ticket).

It is built from FieldRoutes' own documentation (cached in `reference/`) and the behavior the
production `ai-backend` sync jobs depended on, and it reproduces the API's quirks
on purpose: string-typed values, Pacific-time timestamps, `0000-00-00 00:00:00` dates,
search/get limits, `ignoredParams`, negative `officeID` soft deletes, 401/403/429 semantics, and so on.

Why PHP: FieldRoutes is a PHP/MySQL application. PDO, `json_encode` and `$_REQUEST`-style
parameter merging give the same string typing, `\/`-escaped slashes and loose parameter
handling for free, instead of re-implementing them in another language.

- **65 entities** (every `/api/{endpoint}/…` in the Swagger spec and Knowledge Base)
  with `search`, `get`, `/{id}`, and every documented `create` / `update` / `delete` / special action.
- **Realistic seeded company**: 3 offices in different time zones, teams, reps, techs,
  ~750 customers, ~800 subscriptions, appointments, payments, ~8k door knocks.
  Deterministic per seed; dates are relative to *now* so incremental syncs always find work.
- **Test-control API** at `/_mock` (reset, keys, request log, raw records, soft deletes).

---

## Quick start

### Windows, native PHP (no php.ini edits needed)

Install **PHP 8.3 NTS x64**, then:

```powershell
./bin/serve.ps1                 # http://127.0.0.1:8080
```

`serve.ps1` loads `pdo_sqlite`, `sqlite3` and `mbstring` with `-d extension=…` flags if
your `php.ini` doesn't enable them. Options: `-Port 9000`, `-Listen 0.0.0.0`, `-Php C:\path\php.exe`.
On macOS/Linux: `./bin/serve.sh [port] [listen]`.

The SQLite database (`data/mockroutes.sqlite`) is created and seeded on the first request.

### Docker

```powershell
docker compose up --build       # http://localhost:8080
```

### First request

```powershell
curl.exe "http://localhost:8080/api/customer/search?authenticationKey=mock-key&authenticationToken=mock-token&active=1"
```

```powershell
curl.exe -X POST http://localhost:8080/api/customer/get -H "authenticationKey: mock-key" -H "authenticationToken: mock-token" -H "Content-Type: application/json" -d "{\"customerIDs\":[10001,10002]}"
```

### Pointing ai-backend at it

Set the company's `domain` to `http://localhost:8080` (or `http://host.docker.internal:8080`
from inside ai-backend's containers) and its key/token to one of the test keys below.
`mock-unlimited-key` avoids the documented 60/min read limit during a full 365-day sync;
`mock-key` keeps the real limits so you can watch the rate-limit handling work.

---

## Test API keys

All fake. Created on every seed/reset. Manage them with `/_mock/keys`.

| authenticationKey | authenticationToken | What it is |
|---|---|---|
| `mock-key` | `mock-token` | Standard key, offices 1–3, documented default limits (60/min, 3000/day read & write) |
| `mock-unlimited-key` | `mock-unlimited-token` | Same scope, effectively no limits |
| `mock-global-key` | `mock-global-token` | **Global** key (all offices, fallback office 1), 100/10k read, 50/5k write |
| `mock-office2-key` | `mock-office2-token` | Standard key for office 2 only |
| `mock-readonly-key` | `mock-readonly-token` | Read-only: any write → 403 |
| `mock-customer-only-key` | `mock-customer-only-token` | Only the `customer` endpoint → others 403 |
| `mock-expired-key` | `mock-expired-token` | Expired yesterday → 403 |
| `mock-tiny-key` | `mock-tiny-token` | 5 reads/min, 2 writes/min → easy 429s |

---

## FieldRoutes behavior reproduced

Sources: [KB] = `reference/kb/*.md` (FieldRoutes Knowledge Base, API 10.6, Oct 2026),
[Swagger] = `reference/swagger.json`, [ai-backend] = observed by a production sync integration (`ai-backend`).
Where ai-backend (last updated over a year ago) and the current docs disagree, **the docs win**
and the difference is called out.

### Requests
- **URL**: `/api/{endpoint}/{action}` and `/api/{endpoint}/{id}`. No version segment:
  `/api/v1/...` → 404. [KB]
- **Method**: docs say POST only. Production accepted **GET with a query string**
  (ai-backend used nothing else), so GET works by default. `MOCK_REJECT_GET=1` follows the docs literally
  (non-POST → `success:false`, HTTP 200 unless `httpStatusCodes=1`).
- **Params** from the query string and/or the body (JSON, form-urlencoded or XML), merged.
  Credentials go in headers (`authenticationKey`, `authenticationToken`) or params. [KB]
- **Filter values** may be plain (`=`) or a query object `{"operator": "...", "value": ...}` with
  `= != > < >= <= IN, NOT IN, BETWEEN, LIKE, STARTSWITH, ENDSWITH, CONTAINS`. Inside a query string
  that object is URL-encoded JSON (what ai-backend sends). Lists may be JSON arrays, `a,b,c`, or `x[]=`. [KB]
- **Unknown params aren't rejected**: they show up in `ignoredParams` and filter nothing,
  so a typo silently returns *everything*. [KB]
- **Name mismatches** [KB/Swagger]:
  - `customer/search` uses `active`, but records return it as `status`.
  - customer `aPay` is searched/written as `0/1/2` but returned as `"No"`/`"CC"`/`"ACH"`.
  - `door/search` `dateCreated` is an alias of `timeCreated`; `employee/search` `yearsExperience` → `experience`.
  - Search response keys vs `get` params differ for some entities, e.g. `serviceType/search` returns
    `serviceTypeIDs` but `serviceType/get` takes `typeIDs` (likewise review → `feedbackIDs`,
    document → `uploadIDs`, changelog → `changeIDs`, timeClock → `entryIDs`). The Swagger typo
    `applicationMethod/get?applciationMethodIDs` is kept as-is.
  - `*Start` / `*End` variants (`dateUpdatedStart`…) are inclusive; a date-only `*End` covers the whole day.
- **Case-insensitive** string comparisons (MySQL default collation).
- **`BETWEEN` with a date-only upper bound means midnight**: `["2025-01-01","2025-01-02"]`
  excludes `2025-01-02 08:00:00`, as in MySQL. Use full datetimes to include the end day.

### Responses
- Envelope, in FieldRoutes' key order: `params` (echoed, token removed), `tokenUsage`, `tokenLimits`,
  `requestAction`, `endpoint`, `success`, `processingTime` (`"12 milliseconds"`), `count`, the data,
  `propertyName`, `requestAPIKeyType` (`standard`/`global`), `ignoredParams`. [KB]
- **Every value is a string** (`"customerID": "101"`, `"status": "1"`, `"balance": "12.50"`),
  including array members (`"teamIDs": ["12"]`); `null` stays `null`. Search ID arrays are integers. [KB, ai-backend]
- **Pacific time everywhere** (`America/Los_Angeles`), exactly as stored, regardless of the office's
  `timeZone`. Empty datetimes are `"0000-00-00 00:00:00"` (dates `"0000-00-00"`). [KB]
- `employee.dateUpdated` and `door.dateUpdated` are **dates** (no time). [KB]
- Slashes escaped in JSON (`"https:\/\/..."`).

### Limits
- **search**: at most `50,000` IDs (`MOCK_SEARCH_LIMIT`). Page past it with the primary key as a cursor:
  `customerIDs={"operator":">","value":<last id>}`. [KB]
- **get** and **search `includeData=1`**: at most `1,000` records, no exceptions (10.6). Extra IDs in a
  `get` are dropped silently; `includeData` lists the rest in `{entity}IDsNoDataExported`. [KB]
- **Rate limits** per key (or per key group, sharing summed limits), reads and writes separately,
  per minute and per Pacific day. Over the limit → **HTTP 429**, `"You have reached the maximum number
  of read requests per minute..."` (ai-backend matches on that text). [KB, ai-backend]

### Errors
- Missing credentials → **401**; invalid/expired credentials or endpoint not allowed → **403**.
  Always a real status code since 10.6 (`MOCK_LEGACY_AUTH=1` restores the old HTTP 200 + `success:false`). [KB]
- Everything else returns **HTTP 200 with `success: false`** and an `errorMessage`, unless the request
  sends `httpStatusCodes=1` (then 400/404/409…). [KB]
- Unknown action → `"INVALID REQUEST!! badAction"`. [KB]
- Validation messages from the KB, e.g. `Customer X does not belong to office Y.`,
  `A lead cannot be converted into an inactive subscription.`, `Username taken.`

### Office scope
- `officeIDs` on reads: `0` = all offices, a list = those offices, omitted = all of a standard key's offices. [KB]
- **Global keys default to their fallback office (usually 1) when `officeIDs`/`officeID` is omitted**,
  for reads and writes. A classic "where did my data go" bug. [KB]
- Writes target one office via `officeID` (singular). [KB]

### Records
- **Soft deletes negate `officeID`** (office `5` → `-5`) on the customer and everything it owns.
  Those rows drop out of office-scoped searches but are still returned by `get` by ID. One customer
  per office is seeded deleted; delete more with `POST /_mock/customers/{id}/delete`. [KB]
  > ai-backend difference: it only maps `officeID -1` to a "Trash Bin" office, which only matches
  > deletions in office 1. Because deleted rows are excluded from office-scoped searches, its
  > `dateUpdated` sync also never sees them.
- `officeID -1` on teams, service types, cancellation reasons, etc. means **global** (all offices). [KB]
- Computed like the real API: `statusText`, `activeText`, `initialStatusText`, `customer.subscriptionIDs`,
  `subscription.appointmentIDs` / `completedAppointmentIDs`, `team.employeeIDs` (sorted), billing fields
  falling back to service fields.
- Flag-only data: `subscription.initialAppointment` (`includeInitialAppointments=1`),
  `customer.subscriptions` / `customerFlags` / `cancellationNotes` / `additionalContacts` / `portalLogin`.
  Flags accept `1` or `true`.
- `subscription.initialStatus` is `null` with no initial appointment; `"0"` pending, `"1"` completed,
  `"2"` no-show, `"-1"` cancelled. `billingFrequency` is occasionally `"CUSTOM"` (or `-1`). [KB, ai-backend]
- Door `status` includes `-1` besides `0`–`5`. Some reps have `primaryTeam: "0"` with a non-empty
  `teamIDs`; some employee names carry stray whitespace. [ai-backend]
- Every write bumps `dateUpdated`, so incremental syncs pick it up. Freezing a subscription sets
  `dateCancelled`; completing/cancelling an appointment updates its subscription's `initialStatus`.

---

## Configuration

Environment variables (all optional):

| Variable | Default | Effect |
|---|---|---|
| `MOCK_DB_PATH` | `data/mockroutes.sqlite` | SQLite file |
| `MOCK_SEED` | `1337` | Seed for first-boot data |
| `MOCK_SCALE` | `1` | Data volume multiplier (reps, customers) |
| `MOCK_SEARCH_LIMIT` | `50000` | Max IDs per search. Lower it to exercise pagination code |
| `MOCK_GET_LIMIT` | `1000` | Max records per get / includeData |
| `MOCK_REJECT_GET` | `0` | `1` = refuse non-POST requests like the docs say |
| `MOCK_LEGACY_AUTH` | `0` | `1` = pre-10.6 auth errors (HTTP 200, `success:false`) |
| `MOCK_LATENCY_MS` | `0` | Delay every API request |
| `MOCK_FAIL_RATE` | `0` | % of API requests that fail with HTTP 500 (retry testing) |
| `MOCK_ADMIN` | `1` | `0` disables `/_mock` |

```powershell
$env:MOCK_SEARCH_LIMIT = 500; ./bin/serve.ps1
```

---

## Test-control API (`/_mock`)

Not part of FieldRoutes and unauthenticated. Keep the mock local.

| Request | Does |
|---|---|
| `GET /_mock` | Status, config, record counts, keys |
| `POST /_mock/reset?seed=1337&scale=1` | Wipe and reseed (also clears keys and the request log) |
| `GET /_mock/keys` · `POST /_mock/keys` · `DELETE /_mock/keys/{key}` | Manage API keys |
| `POST /_mock/usage/reset` | Clear rate-limit counters |
| `GET /_mock/requests?limit=50` | Recent requests (params, status, error) |
| `GET/PUT/DELETE /_mock/records/{entity}/{id}` | Read, upsert (JSON body is merged) or delete a raw record |
| `POST /_mock/customers/{id}/delete` | FieldRoutes-style soft delete |
| `GET /_mock/swagger.json` · `GET /_mock/schema.json` | Cached spec / the schema the mock runs on |

Create a key:

```powershell
curl.exe -X POST http://localhost:8080/_mock/keys -H "Content-Type: application/json" -d "{\"authKey\":\"acme\",\"authToken\":\"acme-token\",\"type\":\"standard\",\"officeIDs\":[1],\"readOnly\":false,\"endpoints\":null,\"expiresAt\":null,\"group\":\"acme-group\",\"limits\":{\"readPerMinute\":60,\"readPerDay\":3000,\"writePerMinute\":60,\"writePerDay\":3000}}"
```

Seeded IDs: offices `1-3`; employees from `1001`; teams `1` (global), `11/12`, `21/22`, `31/32`;
customers from `10001`; subscriptions `20001 + 2*(customerID-10001)` (+1 for a second one);
appointments from `50001`; payments from `70001`; doors from `300001`; service types `1-8`
(`8` is a service-plan template that `subscription/create` rejects).

---

## Documentation cache

The docs are scraped once and committed, so nothing re-scrapes them at runtime:

```
reference/swagger.json     legacy Swagger 2.0 spec (fieldroutes.dev, 182 paths)
reference/kb/*.md          312 Knowledge Base API articles (knowledgebase.fieldroutes.com)
reference/llms.txt         KB index, FETCHED_AT timestamp
src/schema.json            generated entity schema the server runs on
```

Refresh when FieldRoutes ships changes (see `reference/kb/api-release-notes.md`):

```powershell
python scripts/fetch_docs.py --refresh   # re-download spec + KB articles
python scripts/build_schema.py           # regenerate src/schema.json
```

`fetch_docs.py` without `--refresh` only downloads missing files. Both scripts are stdlib-only Python.
Behavior the docs describe in prose (aliases, value maps, computed fields) lives in `src/Schema.php`,
`src/Render.php` and `src/Writes.php`.

## Tests

```powershell
python tests/smoke_test.py http://127.0.0.1:8080
```

Resets the database, then runs 62 end-to-end checks: ai-backend's exact request shapes plus
every behavior above.

## Layout

```
public/index.php     front controller (routing, body parsing)
src/Api.php          endpoint/action dispatch, search/get
src/Query.php        filter parsing → SQL (operators, aliases, office scope)
src/Render.php       FieldRoutes-shaped records (stringify, computed fields, include flags)
src/Writes.php       create/update/delete + special actions
src/Auth.php         keys, office scope, rate limits, request log
src/Seeder.php       deterministic fake company
src/Admin.php        /_mock API
src/Db.php           SQLite storage (one JSON table for all entities)
```
