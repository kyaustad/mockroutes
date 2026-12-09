---
title: "Get (getData)"
slug: "regions-get-getdata"
updated: 2026-10-16T22:30:10Z
published: 2026-10-16T22:30:10Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/regions-get-getdata"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get (getData)

## 5. Get (getData)

POST
    /api/region/get

Retrieves full records for one or more regions by their IDs. Use this endpoint when you already have a set of region IDs (e.g., from a prior `/search` call) and need the complete data. Results are scoped to the offices accessible by your API credentials, plus global regions (`officeID = -1`).

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `regionIDs` | int | Yes | One or more region IDs to retrieve. Pass a single value or a comma-separated list. |

**Row Limit**
    The `getData` endpoint returns a maximum of **1,000 records** per request. If you need data for more region IDs, split your requests into batches.
  

### Business Rules

- Results are automatically filtered to regions belonging to the offices associated with your API credentials, plus any global regions (officeID = `-1`).
- Records are grouped by `regionID` and ordered by `regionID ASC`.
- If no matching records are found for the supplied IDs (or they belong to inaccessible offices), an empty result set is returned.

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
  "endpoint": "region",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "regions": [
    {
      "regionID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "regions"
}}
```
