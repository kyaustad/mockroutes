---
title: "Search / List"
slug: "reservice-reasons-search-list"
updated: 2026-10-16T22:30:10Z
published: 2026-10-16T22:30:10Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/reservice-reasons-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/reserviceReason/search

Returns a list of reservice reason IDs (and optionally full records) that match the supplied filters. All filters are combined with AND logic.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `reserviceReasonIDs` | int | No | Filter by one or more reservice reason primary keys (array supported). |
| `reserviceReasonID` | int | No | Alias for `reserviceReasonIDs`. Filter by a single primary key. |
| `officeIDs` | int | No | Filter by one or more office IDs that own the reasons. |
| `officeID` | int | No | Alias for `officeIDs`. Filter by a single office ID. |
| `visible` | int | No | Filter by visibility status. `1` = visible, `0` = hidden. |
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
  "endpoint": "reserviceReason",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "reserviceReasonIDs": [101, 102],
  "propertyName": "reserviceReasonIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "reserviceReasonIDsNoDataExported": [],
  "reserviceReasons": [
    {
      "reserviceReasonID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "reserviceReasons"
}
```
