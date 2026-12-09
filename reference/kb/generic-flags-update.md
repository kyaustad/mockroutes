---
title: "Update"
slug: "generic-flags-update"
updated: 2026-10-16T22:30:04Z
published: 2026-10-16T22:30:04Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/generic-flags-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 7. Update

POST
    /api/genericFlag/update

Updates an existing generic flag. Only the fields you include in the request will be modified; omitted fields retain their current values. Returns the `genericFlagID` of the updated record.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `genericFlagID` | int | Yes | The ID of the generic flag to update. |
| `code` | string | No | New flag code. Must remain unique within the office scope. If changed, existing assignments still reference this flag by ID and are unaffected. |
| `description` | string | No | Updated descriptive label for the flag. |
| `type` | string | No | Updated entity type. Allowed values: `CUST`, `SUBS`, `APPT`, `EQAS`, `REGN`, `AFN`. |
| `officeID` | int | No | Change the office scope of the flag. If not provided, the flag retains its current `officeID`. A positive value must reference a valid office. |
| `status` | int | No | Updated status: `1` = Active, `0` = Inactive. |

### Validation Rules

**Business Rules**

- The `genericFlagID` is always required and must reference an existing flag.
- If `officeID` is not provided in the request, the flag retains its original office assignment (no automatic default to `-1`).
- If `code` is supplied, the uniqueness check is performed against the target office (either the newly provided `officeID` or the flag's current office).
- If a positive `officeID` is provided, it must reference a valid office in the system.
- The `type` field, if provided, is validated against the allowed values: `CUST`, `SUBS`, `APPT`, `EQAS`, `REGN`, `AFN`.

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
  "requestAction": "update",
  "endpoint": "genericFlag",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the genericFlagID of the affected record
  "propertyName": "result"
}}
```
