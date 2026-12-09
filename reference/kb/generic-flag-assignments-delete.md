---
title: "Delete"
slug: "generic-flag-assignments-delete"
updated: 2026-10-16T22:30:04Z
published: 2026-10-16T22:30:04Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/generic-flag-assignments-delete"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Delete

## 9. Delete

POST
    /api/genericFlagAssignment/delete

Permanently removes a flag assignment. The underlying entity (customer, appointment, etc.) and the generic flag definition are not affected -- only the link between them is deleted.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `genericFlagAssignmentID` | int | Yes | Primary key of the flag assignment to delete. The assignment's entity must belong to your office. |

### Validation Rules

- Before deletion, the API retrieves the assignment's `entityID` and `type` to validate office ownership.
- If the entity does not belong to your office, the deletion is rejected.

**Irreversible**
    Delete operations cannot be undone. The flag assignment row is permanently removed from the database. Verify the target record before calling this endpoint.
  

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
  "requestAction": "delete",
  "endpoint": "genericFlagAssignment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```
