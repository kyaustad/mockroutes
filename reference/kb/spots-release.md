---
title: "Release"
slug: "spots-release"
updated: 2026-10-16T22:30:12Z
published: 2026-10-16T22:30:12Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/spots-release"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Release

## 8. Release

POST
    /api/spot/release

Releases all active reservations on a given spot, making it immediately available for scheduling by other API consumers. Use this to clean up reservations when a customer abandons a booking flow.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `spotID` | int | Yes | The spot ID whose reservations should be released. |

### Business Rules

- The spot must belong to an office accessible by the API key. If the ownership check fails, an error is thrown.
- **All** reservations on the specified spot are deleted, not just the caller's. Use with care in multi-consumer environments.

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
  "requestAction": "release",
  "endpoint": "spot",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```
