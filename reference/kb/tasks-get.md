---
title: "Get"
slug: "tasks-get"
updated: 2026-10-16T22:30:14Z
published: 2026-10-16T22:30:14Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/tasks-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/task/get

Retrieves one or more task records by their IDs. Returns full task data including the joined category description. Only tasks belonging to offices associated with your API credentials are accessible.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `taskIDs` | int / array | Yes | One or more task IDs to retrieve. |

### Response

Returns task records keyed by task ID (same shape as entries in the `data` block of `/search` with `includeData=1`).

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
  "endpoint": "task",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "taskIDs": [101, 102],
  "propertyName": "taskIDs"
}}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "taskIDsNoDataExported": [],
  "tasks": [
    {
      "taskID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "tasks"
}}
```
