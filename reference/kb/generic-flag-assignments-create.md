---
title: "Create"
slug: "generic-flag-assignments-create"
updated: 2026-10-16T22:30:04Z
published: 2026-10-16T22:30:04Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/generic-flag-assignments-create"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create

## 7. Create

POST
    /api/genericFlagAssignment/create

Creates a new flag assignment, linking a generic flag to a business entity. The API validates that the specified `entityID` exists and belongs to the office associated with your credentials before creating the record.

**Pre-requisite**
    The `genericFlagID` must reference an existing generic flag. Use `/api/genericFlag/search` to discover available flags for your office before creating assignments.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `genericFlagID` | int | Yes | Foreign key to the generic flag definition. Must reference a valid flag in the `genericFlags` table. |
| `entityID` | int | Yes | The ID of the entity to assign the flag to. Must be a positive integer referencing a valid record in the table corresponding to `type`. The entity must belong to one of your API credentials' offices. |
| `type` | string | Yes | The entity type code. Must be one of: `CUST` (Customer), `APPT` (Appointment), `SUBS` (Subscription), `EQAS` (Equipment), `REGN` (Region). |

### Validation Rules

- `entityID` must not be `null` or negative. If it is, the request is rejected with: *"entityID must exist!"*
- The entity referenced by `entityID` must exist in the corresponding table and belong to the office(s) associated with your API credentials. If it does not, the request is rejected with: *"Entity {entityID} does not belong to office {officeID}."*
- The `type` value must match one of the five supported entity type codes. Unsupported types will fail validation.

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
  "requestAction": "search",
  "endpoint": "genericFlagAssignment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the genericFlagAssignmentID of the affected record
  "propertyName": "result"
}}
```
