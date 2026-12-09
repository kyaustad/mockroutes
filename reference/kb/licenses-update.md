---
title: "Update"
slug: "licenses-update"
updated: 2026-10-16T22:30:06Z
published: 2026-10-16T22:30:06Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/licenses-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 7. Update

POST
    /api/license/update

Modifies an existing license record. Pass only the fields you wish to change along with the required `licenseID`. Note that `employeeID` and `isWDOLicense` cannot be changed after creation.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `licenseID` | int | Yes | Primary key of the license record to update. |
| `licenseNumber` | string | No | Updated license number. |
| `states` | string | No | Updated comma-separated list of state IDs where this license is valid. |
| `skills` | string | No | Updated comma-separated list of skill IDs associated with this license. |

**Immutable Fields**
    The `employeeID` and `isWDOLicense` fields cannot be modified after the license is created. To change these values, delete the existing license and create a new one.
  

### Business Rules

- The same ownership validation applies as with create: the referenced employee must belong to your office, and any referenced skills must also belong to your office.
- All optional fields that are omitted will remain unchanged on the record.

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
  "endpoint": "license",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the licenseID of the affected record
  "propertyName": "result"
}}
```
