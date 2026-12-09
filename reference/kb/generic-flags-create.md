---
title: "Create"
slug: "generic-flags-create"
updated: 2026-10-16T22:30:04Z
published: 2026-10-16T22:30:04Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/generic-flags-create"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create

## 6. Create

POST
    /api/genericFlag/create

Creates a new generic flag definition. The flag's `code` must be unique within the specified office scope. Returns the `genericFlagID` of the newly created flag.

### Request Parameters

| Parameter | Type | Required | Default | Description |
| --- | --- | --- | --- | --- |
| `code` | string | Yes | -- | Short alphanumeric code for the flag. Must be unique within the target `officeID`. Used in reports, filters, and API integrations as a human-readable identifier. |
| `description` | string | Yes | -- | Descriptive label for the flag. Displayed in the UI when assigning or viewing flags. |
| `type` | string | Yes | -- | Entity type this flag applies to. Allowed values: `CUST` (Customer), `SUBS` (Subscription), `APPT` (Appointment), `EQAS` (Equipment Asset), `REGN` (Region), `AFN` (Affiliate Network). |
| `officeID` | int | No | `-1` | Office availability. Set to `-1` for a global flag visible to all offices, or pass a specific `officeID` to restrict the flag to that office. The supplied `officeID` must reference a valid, existing office. |
| `status` | int | No | `1` | Flag status: `1` = Active, `0` = Inactive. Active flags are available for assignment; inactive flags are hidden from selection UIs but remain on previously assigned records. |

### Validation Rules

**Business Rules**

- The `code` must be unique within the same `officeID`. If a flag with the same code already exists for the target office, the request will be rejected.
- If a positive `officeID` is provided, it must reference a valid office in the system. Invalid office IDs will result in an error.
- The `type` field is strictly validated against the allowed values: `CUST`, `SUBS`, `APPT`, `EQAS`, `REGN`, `AFN`.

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
  "endpoint": "genericFlag",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the genericFlagID of the affected record
  "propertyName": "result"
}}
```
