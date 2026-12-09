---
title: "Get (getData)"
slug: "collection-stages-get-getdata"
updated: 2026-10-16T22:29:59Z
published: 2026-10-16T22:29:59Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/collection-stages-get-getdata"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get (getData)

## 5. Get (getData)

POST
    /api/collectionStage/get

Retrieves one or more full collection stage records by their IDs. Records are filtered to the offices associated with the current API session. Only stages with `stageType = 'COLLECTION'` are returned.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `stageID` | int | Yes | The primary key of the collection stage to retrieve. |

### Business Rules

- The returned record is scoped to the office IDs in the current session. If the requested `stageID` belongs to an office you do not have access to, an empty result is returned.
- A `limit` parameter may be used internally but is not typically needed for single-record retrieval.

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
  "endpoint": "collectionStage",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "collectionStages": [
    {
      "stageID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "collectionStages"
}}
```
