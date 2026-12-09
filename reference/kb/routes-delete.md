---
title: "Delete"
slug: "routes-delete"
updated: 2026-10-16T22:30:10Z
published: 2026-10-16T22:30:10Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/routes-delete"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Delete

## 9. Delete

POST
    /api/route/delete

Permanently removes a route. The route must belong to the authenticated API key's office.

**Irreversible**
    Delete operations cannot be undone. Verify the target route before calling this endpoint. Any appointments on the route should be rescheduled or cancelled prior to deletion.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `routeID` | int | Yes | Primary key of the route to delete. Must belong to the authenticated office. |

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
  "endpoint": "route",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```
