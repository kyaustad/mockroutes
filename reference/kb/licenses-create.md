---
title: "Create"
slug: "licenses-create"
updated: 2026-10-16T22:30:06Z
published: 2026-10-16T22:30:06Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/licenses-create"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create

## 6. Create

POST
    /api/license/create

Creates a new employee license record. The employee must belong to the office associated with your API credentials.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `employeeID` | int | Yes | The ID of the employee who holds this license. The employee must belong to the office associated with your API credentials. |
| `licenseNumber` | string | Yes | The official license number issued by the licensing authority. |
| `isWDOLicense` | int | No | Set to `1` to mark this as a Wood Destroying Organism (WDO) license. Defaults to `0` (standard license). |
| `states` | string | No | Comma-separated list of state IDs where this license is valid (e.g. `"12,15,22"`). |
| `skills` | string | No | Comma-separated list of skill IDs associated with this license (e.g. `"3,7"`). |

### Business Rules

- The `employeeID` must reference an employee that belongs to the office(s) associated with your API credentials. If the employee does not belong to your office, the request will be rejected.
- If a `skillID` is provided, it must belong to the same office as your API credentials.

**Ownership Validation**
    Both the employee and any referenced skills are validated against your API key's office. Requests referencing entities from other offices will be rejected with an error message indicating the ownership mismatch.
  

### Response

```
{
  "params": { /* echoed request parameters */ },
  "tokenUsage": { "requestsReadToday": "1", ... },
  "tokenLimits": {
    "limitReadRequestsPerMinute": 60,
    "limitReadRequestsPerDay": 3000,
    "limitWriteRequestsPerMinute": 60,
    "limitWriteRequestsPerDay": 3000
  },
  "requestAction": "create",
  "endpoint": "license",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the licenseID of the affected record
  "propertyName": "result"
}}
```
