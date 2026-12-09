---
title: "Update"
slug: "routes-update"
updated: 2026-10-16T22:30:10Z
published: 2026-10-16T22:30:10Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/routes-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 7. Update

POST
    /api/route/update

Modifies an existing route. Currently supports updating the `assignedTech` and `title` fields. The `templateID` is immutable and cannot be changed after creation.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `routeID` | int | Yes | Primary key of the route to update. Must belong to the authenticated office. |
| `date` | date | No | Accepted but does not change the route date after creation. |
| `assignedTech` | int | No | Employee ID to assign as the primary technician. The technician must belong to the authenticated office and must not have another route on the same day. |
| `autoCreateGroup` | int | No | Accepted but not used during update. |
| `groupID` | int | No | Accepted but not used during update. |
| `title` | string | No | Updated subtitle / display name for the route card. |

**Updatable Fields**
    Only `assignedTech` and `title` are persisted during an update. Other parameters from the create endpoint are accepted but ignored. The `templateID` is not available for update.
  

### Business Rules

- **Route ownership:** The `routeID` must belong to the authenticated API key's office.
- **Employee ownership:** The `assignedTech` employee must belong to the authenticated office.
- **Technician conflict check:** If assigning a new technician, the system verifies the tech does not already have a different route on the same day.
- **App-write override:** The update uses the primary write database (not the read replica) to ensure immediate consistency when reading back the route.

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
  "endpoint": "route",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the routeID of the affected record
  "propertyName": "result"
}}
```
