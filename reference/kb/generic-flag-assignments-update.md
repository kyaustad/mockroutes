---
title: "Update"
slug: "generic-flag-assignments-update"
updated: 2026-10-16T22:30:04Z
published: 2026-10-16T22:30:04Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/generic-flag-assignments-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 8. Update

POST
    /api/genericFlagAssignment/update

Updates an existing flag assignment. Only the `genericFlagID` field can be modified -- the `entityID` and `type` are immutable after creation. To change the entity or type, delete the assignment and create a new one.

**Immutable Fields**
    The `entityID` and `type` fields cannot be changed via update. Only the `genericFlagID` (i.e., which flag is assigned) can be modified.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `genericFlagAssignmentID` | int | Yes | Primary key of the flag assignment to update. The assignment must exist and its entity must belong to your office. |
| `genericFlagID` | int | Yes | The new generic flag ID to associate with this assignment. Must reference a valid flag in the `genericFlags` table. |

### Validation Rules

- The existing assignment is looked up by `genericFlagAssignmentID`. Its current `entityID` and `type` are retrieved and validated against your office permissions.
- If the entity does not belong to your office, the update is rejected with: *"Entity {entityID} does not belong to office {officeID}."*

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
  "endpoint": "genericFlagAssignment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the genericFlagAssignmentID of the affected record
  "propertyName": "result"
}}
```
