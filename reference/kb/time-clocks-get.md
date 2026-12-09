---
title: "Get"
slug: "time-clocks-get"
updated: 2026-10-16T22:30:16Z
published: 2026-10-16T22:30:16Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/time-clocks-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/timeClock/get

Retrieves one or more time clock entries by their IDs.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `entryID` | int | Yes | The ID of the time clock entry to retrieve. |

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
  "requestAction": "get",
  "endpoint": "timeClock",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "timeClocks": [
    {
      "entryID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "timeClocks"
}}
```
