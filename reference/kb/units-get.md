---
title: "Get"
slug: "units-get"
updated: 2026-10-16T22:30:16Z
published: 2026-10-16T22:30:16Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/units-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/unit/get

Retrieves one or more unit records by their IDs. This endpoint is typically used to fetch full data for specific units after a search, or to retrieve records whose IDs exceeded the search data limit.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `unitIDs` | int \| array<int> | Yes | The ID(s) of the unit record(s) to retrieve. Accepts a single value or an array. |
| `dataLink` | bool | No | If `1`, includes any associated data link records nested under each unit record. |

### Business Rules

- Only units with `unitID &gt; 0` belonging to customers in the API key's authorized offices are returned.
- Results are ordered by `unitID ASC`.
- The default data limit is 1,000 rows per request.

### Response

Returns an array of unit record objects, each containing the fields described in the [Data Model](/apidocs/units-get#data-model) section.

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
  "endpoint": "unit",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the unitID of the affected record
  "propertyName": "result"
}}
```
