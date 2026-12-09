---
title: "Block"
slug: "spots-block"
updated: 2026-10-16T22:30:12Z
published: 2026-10-16T22:30:12Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/spots-block"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Block

## 9. Block

POST
    /api/spot/block

Blocks one or more spots, setting their capacity to zero and assigning a block description (reason). Blocked spots cannot receive appointments. This is used for technician breaks, meetings, training, or any non-service activity. After blocking, a route-change notification is sent to refresh connected clients.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `spotID` | int | Conditional | A single spot ID to block. Either `spotID` or `spotIDs` (or both) must be provided. |
| `spotIDs` | array<int> | Conditional | Array of spot IDs to block. If `spotID` is also provided, it is appended to this array. |
| `description` | string | No | Reason for blocking (e.g., "Lunch", "Training"). Defaults to `"Break"`. HTML tags are sanitized. |

### Business Rules

- All specified spots must belong to the office associated with the API key. If any spot fails the ownership check, an error is thrown listing the inaccessible spot IDs.
- The `description` parameter is sanitized with `FILTER_SANITIZE_STRING` to prevent XSS injection.
- After blocking, each affected route is refreshed in real time for the mobile app and dispatch views.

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
  "requestAction": "block",
  "endpoint": "spot",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the spotID of the affected record
  "propertyName": "result"
}}
```
