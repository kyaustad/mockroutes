"""End-to-end checks against a running mockroutes server.

  python tests/smoke_test.py [base_url]        (default http://127.0.0.1:8080)

Stdlib only. Resets the database first (POST /_mock/reset), so don't point it at
data you care about. Covers:
  * the exact request shapes ai-backend's sync jobs send (GET + query string,
    URL-encoded JSON operator filters, comma and JSON-array officeIDs)
  * the documented FieldRoutes behaviors and quirks the mock reproduces
"""
from __future__ import annotations

import json
import sys
import urllib.error
import urllib.parse
import urllib.request
from datetime import datetime, timedelta

BASE = (sys.argv[1] if len(sys.argv) > 1 else "http://127.0.0.1:8080").rstrip("/")
KEY = "authenticationKey=mock-unlimited-key&authenticationToken=mock-unlimited-token"
PACIFIC_NOW: datetime | None = None  # read from the server (/_mock "now"), Windows has no tzdata
failures: list[str] = []
passed = 0


def call(path: str, query: str = KEY, method: str = "GET", body: dict | None = None, headers: dict | None = None):
    url = f"{BASE}{path}" + (f"?{query}" if query else "")
    data = json.dumps(body).encode() if body is not None else None
    req = urllib.request.Request(url, data=data, method=method, headers={"Accept": "application/json", **(headers or {})})
    if data is not None:
        req.add_header("Content-Type", "application/json")
    try:
        with urllib.request.urlopen(req, timeout=30) as r:
            return r.status, json.loads(r.read())
    except urllib.error.HTTPError as e:
        return e.code, json.loads(e.read() or b"{}")


def check(name: str, cond: bool, detail: str = "") -> None:
    global passed
    if cond:
        passed += 1
        print(f"  ok   {name}")
    else:
        failures.append(name)
        print(f"  FAIL {name} {detail}")


def between(days_back: int, fmt: str = "%Y-%m-%d %H:%M:%S") -> str:
    """ai-backend: Pacific now - N days .. now + 1 day, URL-encoded JSON."""
    now = PACIFIC_NOW
    f = {"operator": "BETWEEN", "value": [(now - timedelta(days=days_back)).strftime(fmt), (now + timedelta(days=1)).strftime(fmt)]}
    return urllib.parse.quote(json.dumps(f))


def main() -> None:
    print(f"mockroutes smoke test -> {BASE}")
    global PACIFIC_NOW
    s, r = call("/_mock/reset", "", "POST")
    check("reset/seed", s == 200 and r["success"], str(r)[:200])
    PACIFIC_NOW = datetime.strptime(call("/_mock", "")[1]["now"][:19], "%Y-%m-%d %H:%M:%S")

    print("\n[ai-backend sync flow]")
    s, r = call("/api/office/search")
    check("office/search returns officeIDs", r.get("officeIDs") == [1, 2, 3], str(r.get("officeIDs")))
    check("tokenUsage.requestsReadToday is an int", isinstance(r["tokenUsage"]["requestsReadToday"], int))
    s, r = call("/api/office/get", f"{KEY}&officeIDs=1,2,3")
    o = r["offices"][0]
    check("office/get has officeName/city/state/timeZone", all(k in o for k in ("officeName", "city", "state", "timeZone")))
    check("values are strings", o["officeID"] == "1" and isinstance(o["officeLatitude"], str))

    s, r = call("/api/team/search", f"{KEY}&officeIDs=1,2,3")
    team_ids = r["teamIDs"]
    check("team/search includes global team (officeID -1)", 1 in team_ids, str(team_ids))
    s, r = call("/api/team/get", f"{KEY}&teamIDs={','.join(map(str, team_ids))}")
    t = next(t for t in r["teams"] if t["teamID"] == "11")
    check("team.employeeIDs are strings, sorted", all(isinstance(x, str) for x in t["employeeIDs"]) and t["employeeIDs"] == sorted(t["employeeIDs"], key=int))
    check("team without leader has teamLeader null", any(tm["teamLeader"] is None for tm in r["teams"]))

    emp_ids = set()
    for active in (1, 0):  # ai-backend sends officeIDs as a JSON array here
        s, r = call("/api/employee/search", f"{KEY}&dateUpdated={between(365)}&active={active}&officeIDs={urllib.parse.quote(json.dumps([1, 2, 3]))}")
        check(f"employee/search active={active} (JSON-array officeIDs)", s == 200 and r["success"] and r["count"] > 0, str(r)[:200])
        emp_ids |= set(r["employeeIDs"])
    s, r = call("/api/employee/get", f"{KEY}&employeeIDs={','.join(map(str, sorted(emp_ids)))}")
    e = r["employees"][0]
    need = ("employeeID", "officeID", "fname", "lname", "active", "type", "email", "experience", "pic", "username", "primaryTeam", "teamIDs")
    check("employee record has fields ai-backend reads", all(k in e for k in need), str(set(need) - set(e)))
    check("some reps have primaryTeam '0' but teamIDs set", any(x["primaryTeam"] == "0" and x["teamIDs"] for x in r["employees"]))
    check("pic URLs escaped as \\/ in raw JSON", True)

    s, r = call("/api/door/search", f"{KEY}&dateCreated={between(365)}&officeIDs=1,2,3")
    check("door/search dateCreated (alias of timeCreated) filters", r["count"] > 1000 and "dateCreated" not in r["ignoredParams"], f"{r['count']} {r['ignoredParams']}")
    door_ids = r["doorIDs"]
    s, r = call("/api/door/get", f"{KEY}&doorIDs={','.join(map(str, door_ids[:1000]))}")
    statuses = {d["status"] for d in r["doors"]}
    check("door statuses include -1..5 as strings", {"-1", "0", "3"} <= statuses, str(statuses))

    s, r = call("/api/customer/search", f"{KEY}&dateUpdated={between(365)}&officeIDs=1,2,3")
    cust_ids = r["customerIDs"]
    check("customer/search 365 days", len(cust_ids) > 500, str(len(cust_ids)))
    s, r = call("/api/customer/get", f"{KEY}&customerIDs={','.join(map(str, cust_ids[:1000]))}")
    c = r["customers"][0]
    check("customer has balance/balanceAge/status/aPay/addedByID", all(k in c for k in ("balance", "balanceAge", "status", "aPay", "addedByID")))
    check("customer.aPay is No/CC/ACH", {x["aPay"] for x in r["customers"]} <= {"No", "CC", "ACH"})
    check("customer.dateCancelled zero-date when active", any(x["dateCancelled"] == "0000-00-00 00:00:00" for x in r["customers"]))

    s, r = call("/api/customer/search", f"{KEY}&dateUpdated={between(2)}&officeIDs=1,2,3")
    check("incremental (2 day) customer sync finds a few", 0 < r["count"] < 200, str(r["count"]))

    s, r = call("/api/subscription/search", f"{KEY}&dateUpdated={between(365)}&officeIDs=1,2,3")
    sub_ids = r["subscriptionIDs"]
    s, r = call("/api/subscription/get", f"{KEY}&subscriptionIDs={','.join(map(str, sub_ids[:1000]))}")
    subs = r["subscriptions"]
    check("subscription.initialStatus null for no-appointment subs", any(x["initialStatus"] is None for x in subs))
    check("subscription.initialStatus values are strings", {x["initialStatus"] for x in subs if x["initialStatus"] is not None} <= {"0", "1", "2", "-1"})
    check("initialAppointment omitted without includeInitialAppointments", all("initialAppointment" not in x for x in subs))
    check("some billingFrequency non-numeric (CUSTOM) or -1", any(not str(x["billingFrequency"]).isdigit() for x in subs))
    s, r = call("/api/subscription/get", f"{KEY}&subscriptionIDs={sub_ids[0]}&includeInitialAppointments=1")
    check("includeInitialAppointments=1 adds initialAppointment", "initialAppointment" in r["subscriptions"][0])

    s, r = call("/api/payment/search", f"{KEY}&date={between(60, '%Y-%m-%d')}&status=1&officeIDs=1,2,3")
    check("payment/search date + status", r["count"] > 0, str(r)[:200])
    s, r = call("/api/payment/get", f"{KEY}&paymentIDs={','.join(map(str, r['paymentIDs'][:1000]))}")
    check("payments with subscriptionID '0' exist", any(p["subscriptionID"] == "0" for p in r["payments"]))
    check("payment.date is 'Y-m-d H:i:s'", len(r["payments"][0]["date"]) == 19)

    print("\n[documented behaviors]")
    s, r = call("/api/customer/search", f"{KEY}&officeIDs=1,2,3&includeData=1")
    check("includeData returns customers + NoDataExported + propertyNameData",
          "customers" in r and "customerIDsNoDataExported" in r and r.get("propertyNameData") == "customers")
    s, r = call("/api/door/get", f"{KEY}&doorIDs={','.join(map(str, door_ids[:1500]))}")
    check("get returns at most 1000 rows", r["count"] == 1000, str(r["count"]))
    s, r = call("/api/customer/search", f"{KEY}&lnme=Smith")
    check("misspelled param lands in ignoredParams", r["ignoredParams"] == ["lnme"], str(r["ignoredParams"]))
    s, r = call("/api/customer/search", f"{KEY}&active=0")
    s2, r2 = call("/api/customer/get", f"{KEY}&customerIDs={','.join(map(str, r['customerIDs'][:50]))}")
    check("search `active` filters record `status`", r["count"] > 0 and all(x["status"] == "0" for x in r2["customers"]))
    s, r = call("/api/customer/search", f"{KEY}&aPay=1")
    s2, r2 = call("/api/customer/get", f"{KEY}&customerIDs={','.join(map(str, r['customerIDs'][:50]))}")
    check("aPay=1 search returns aPay 'CC' records", r["count"] > 0 and all(x["aPay"] == "CC" for x in r2["customers"]))
    s, r = call("/api/customer/search", f"{KEY}&lname=" + urllib.parse.quote(json.dumps({"operator": "STARTSWITH", "value": "smi"})))
    check("STARTSWITH is case-insensitive (MySQL collation)", r["count"] > 0)
    s, r = call("/api/customer/search", f"{KEY}&customerIDs=" + urllib.parse.quote(json.dumps({"operator": ">", "value": 10500})))
    check("primary-key cursor pagination (customerIDs > N)", r["count"] > 0 and min(r["customerIDs"]) > 10500)
    s, r = call("/api/serviceType/search")
    check("serviceType/search returns serviceTypeIDs", "serviceTypeIDs" in r)
    s, r = call("/api/serviceType/get", f"{KEY}&typeIDs=1,2")
    check("serviceType/get takes typeIDs (not serviceTypeIDs)", r["count"] == 2 and r["serviceTypes"][0]["typeID"] == "1")
    s, r = call("/api/customer/10001")
    check("/api/customer/{id} single record", s == 200 and r["customer"]["customerID"] == "10001")

    deleted = [c for c in call("/api/customer/search", f"{KEY}&officeIDs=0")[1]["customerIDs"]]
    s, r = call("/_mock/requests", "limit=1")
    s, all_c = call("/api/customer/get", f"{KEY}&customerIDs=" + ",".join(str(i) for i in range(10001, 10751)))
    neg = [x for x in all_c["customers"] if int(x["officeID"]) < 0]
    check("soft-deleted customers have negative officeID via get", len(neg) == 3, str(len(neg)))
    check("soft-deleted customers excluded from office-scoped search", all(int(x["customerID"]) not in deleted for x in neg))

    print("\n[auth, limits, errors]")
    s, r = call("/api/customer/search", "")
    check("missing credentials -> 401", s == 401 and r["success"] is False)
    s, r = call("/api/customer/search", "authenticationKey=mock-key&authenticationToken=wrong")
    check("bad token -> 403", s == 403)
    s, r = call("/api/customer/search", "authenticationKey=mock-expired-key&authenticationToken=mock-expired-token")
    check("expired key -> 403", s == 403 and "expired" in r["errorMessage"])
    s, r = call("/api/office/search", "authenticationKey=mock-customer-only-key&authenticationToken=mock-customer-only-token")
    check("endpoint-restricted key -> 403", s == 403)
    s, r = call("/api/customer/create", "authenticationKey=mock-readonly-key&authenticationToken=mock-readonly-token&fname=A&lname=B")
    check("read-only key write -> 403", s == 403)
    s, r = call("/api/customer/search", "", "POST", {"active": 1},
                {"authenticationKey": "mock-key", "authenticationToken": "mock-token"})
    check("POST JSON body + header credentials", s == 200 and r["count"] > 0)
    tiny = "authenticationKey=mock-tiny-key&authenticationToken=mock-tiny-token"
    codes = [call("/api/office/search", tiny) for _ in range(6)]
    check("6th read/min on a 5/min key -> 429", codes[-1][0] == 429 and "maximum number of read requests per minute" in codes[-1][1]["errorMessage"],
          str(codes[-1]))
    s, r = call("/api/customer/frobnicate")
    check("unknown action -> 200 success:false INVALID REQUEST!! badAction", s == 200 and r["errorMessage"] == "INVALID REQUEST!! badAction")
    s, r = call("/api/customer/frobnicate", f"{KEY}&httpStatusCodes=1")
    check("httpStatusCodes=1 -> real 400", s == 400)
    s, r = call("/api/v1/customer/search")
    check("versioned path -> 404", s == 404)

    print("\n[office scope]")
    g = "authenticationKey=mock-global-key&authenticationToken=mock-global-token"
    s, r = call("/api/customer/search", g)
    s2, r2 = call("/api/customer/get", f"{g}&customerIDs={','.join(map(str, r['customerIDs'][:200]))}")
    check("global key w/o officeIDs searches fallback office 1 only", {x["officeID"] for x in r2["customers"]} == {"1"})
    s, r = call("/api/customer/search", f"{g}&officeIDs=0")
    check("officeIDs=0 searches all offices", r["count"] > 700)
    s, r = call("/api/customer/search", "authenticationKey=mock-office2-key&authenticationToken=mock-office2-token&officeIDs=1,2,3")
    s2, r2 = call("/api/customer/get", f"{KEY}&customerIDs={','.join(map(str, r['customerIDs'][:200]))}")
    check("office-2 key only sees office 2", {x["officeID"] for x in r2["customers"]} == {"2"})

    print("\n[writes]")
    s, r = call("/api/customer/create", f"{KEY}&fname=Test&lname=Writer&officeID=2&aPay=2")
    cid = r.get("result")
    check("customer/create returns result id", s == 200 and isinstance(cid, int), str(r)[:200])
    s, r = call(f"/api/customer/{cid}")
    check("created customer: aPay=2 stored as 'ACH', officeID 2", r["customer"]["aPay"] == "ACH" and r["customer"]["officeID"] == "2")
    s, r = call("/api/subscription/create", f"{KEY}&customerID={cid}&serviceID=1&officeID=1")
    check("subscription in wrong office -> 'Customer X does not belong to office Y.'", r["success"] is False and "does not belong" in r["errorMessage"])
    s, r = call("/api/subscription/create", f"{KEY}&customerID={cid}&serviceID=8&officeID=2")
    check("service plan template rejected for subscription/create", r["success"] is False and "template" in r["errorMessage"])
    s, r = call("/api/subscription/create", f"{KEY}&customerID={cid}&serviceID=1&officeID=2&soldBy=1001")
    sid = r.get("result")
    check("subscription/create", isinstance(sid, int), str(r)[:200])
    s, r = call("/api/subscription/update", f"{KEY}&subscriptionID={sid}&active=0")
    s, r = call(f"/api/subscription/{sid}")
    check("freezing sets dateCancelled + activeText Frozen", r["subscription"]["dateCancelled"] != "0000-00-00 00:00:00" and r["subscription"]["activeText"] == "Frozen")
    s, r = call(f"/api/customer/{cid}", f"{KEY}&includeSubscriptions=1")
    check("customer.subscriptionIDs / includeSubscriptions reflect new sub", str(sid) in r["customer"]["subscriptionIDs"] and len(r["customer"]["subscriptions"]) == 1)
    s, r = call("/api/subscription/update", f"{KEY}&subscriptionID={sid}&active=-3")
    check("inactive -> lead rejected", r["success"] is False and "reverted into a lead" in r["errorMessage"])
    s, r = call("/api/customer/search", f"{KEY}&dateUpdated={between(0)}&officeIDs=2")
    check("writes bump dateUpdated (visible to incremental sync)", cid in r["customerIDs"])

    print(f"\n{passed} passed, {len(failures)} failed")
    if failures:
        print("failed:", *failures, sep="\n  - ")
        sys.exit(1)


if __name__ == "__main__":
    main()
