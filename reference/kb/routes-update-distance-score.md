---
title: "Update Distance Score"
slug: "routes-update-distance-score"
updated: 2026-10-16T22:30:10Z
published: 2026-10-16T22:30:10Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/routes-update-distance-score"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update Distance Score

## 8. Update Distance Score

POST
    /api/route/updateDistanceScore

Recalculates and updates the `distanceScore` for one or more routes. This is typically called after appointments on a route have been reordered, added, or removed to refresh the cached distance optimization score. After updating, the endpoint returns full route data for the affected routes.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `routeIDs` | array<int> | Yes | Array of route IDs to recalculate distance scores for. Also accepts a single integer, which will be wrapped into an array automatically. |

**Return Value**
    Unlike most update endpoints, `updateDistanceScore` returns the full route data (same structure as `getData`) for all specified routes after recalculation. This allows you to immediately inspect the updated scores without a separate getData call.
  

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
  "requestAction": "updateDistanceScore",
  "endpoint": "route",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the routeID of the affected record
  "propertyName": "result"
}}
```
