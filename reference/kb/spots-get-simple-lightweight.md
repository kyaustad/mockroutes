---
title: "Get Simple (Lightweight)"
slug: "spots-get-simple-lightweight"
updated: 2026-10-16T22:30:12Z
published: 2026-10-16T22:30:12Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/spots-get-simple-lightweight"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get Simple (Lightweight)

## 6. Get Simple (Lightweight)

POST
    /api/spot/getSimple

Returns spot information **without building the route** (i.e., without positioning floating appointments). This endpoint addresses the processing cost of `getData`, which can cause server instability for large offices. Use this when you do not need computed distance metrics or precise floating appointment positions.

**When to Use**
    Prefer `getSimple` for dashboards, availability checks, and high-frequency polling. Use full `getData` only when you need distance-to-neighbor calculations for route optimization.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `spotIDs` | array<int> | Yes | Array of spot IDs to retrieve. |

### Business Rules

- Limited to spots within the offices authorized by the API key.
- Returns up to 1,000 records per request.
- The `currentAppointment` field reflects the last route build and may be slightly stale if the route has not been rebuilt recently.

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
  "requestAction": "getSimple",
  "endpoint": "spot",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the spotID of the affected record
  "propertyName": "result"
}}
```
