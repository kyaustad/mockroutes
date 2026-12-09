---
title: "Search / List"
slug: "collection-stages-search-list"
updated: 2026-10-16T22:29:59Z
published: 2026-10-16T22:29:59Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/collection-stages-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/collectionStage/search

Returns a list of collection stage IDs (and optionally full records) matching the supplied filters. All filters are combined with AND logic. Results are ordered by `stageID ASC` and limited to 50,000 rows.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `stageIDs` | array<int> | No | Filter by one or more stage IDs. Pass as a comma-separated list or array. |
| `officeID` | int | No | Filter by the owning office ID. When omitted, results include stages from all offices accessible to your API credentials. |
| `includeData` | int | No | If `1`, return full records in addition to IDs. **Limited to 1,000 rows per request when data is included.** |

**Implicit Filter**
    All search queries automatically include `stageType = 'COLLECTION'`. You do not need to specify this filter.
  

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
  "requestAction": "search",
  "endpoint": "collectionStage",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "collectionStageIDs": [101, 102],
  "propertyName": "collectionStageIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "collectionStageIDsNoDataExported": [],
  "collectionStages": [
    {
      "stageID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "collectionStages"
}
```
