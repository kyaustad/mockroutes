---
title: "Unblock"
slug: "spots-unblock"
updated: 2026-10-16T22:30:12Z
published: 2026-10-16T22:30:12Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/spots-unblock"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Unblock

## 10. Unblock

POST
    /api/spot/unblock

Restores one or more previously blocked spots to their normal capacity, making them available for appointment scheduling again. A route-change notification is sent for each affected route.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `spotID` | int | Conditional | A single spot ID to unblock. Either `spotID` or `spotIDs` (or both) must be provided. |
| `spotIDs` | array<int> | Conditional | Array of spot IDs to unblock. If `spotID` is also provided, it is appended to this array. |

### Business Rules

- All specified spots must belong to the office associated with the API key. Inaccessible spots trigger an error with a list of offending IDs.
- After unblocking, each affected route is refreshed in real time for the mobile app and dispatch views.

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
  "requestAction": "unblock",
  "endpoint": "spot",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the spotID of the affected record
  "propertyName": "result"
}}
```
