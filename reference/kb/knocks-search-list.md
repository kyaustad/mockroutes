---
title: "Search / List"
slug: "knocks-search-list"
updated: 2026-10-29T16:47:20Z
published: 2026-10-29T16:47:20Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/knocks-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/knock/search

Returns a list of knock IDs (and optionally full records) that match the supplied filters. All filters are combined with AND logic.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `knockID` | int | No | Filter by primary key. Supports single value or array. |
| `doorID` | int | No | Filter by the door the knock is associated with. |
| `dateAdded` | date | No | Filter by knock creation date. Supports date range operators. |
| `dateUpdated` | date | No | Filter by last update date. Supports date range operators. |
| `includeData` | int | No | If `1`, return full records in addition to IDs. **Limited to 1,000 rows per request.** |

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
  "endpoint": "knock",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "knockIDs": [101, 102],
  "propertyName": "knockIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "knockIDsNoDataExported": [],
  "knocks": [
    {
      "knockID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "knocks"
}
```
