---
title: "Search / List"
slug: "insects-search-list"
updated: 2026-10-16T22:30:06Z
published: 2026-10-16T22:30:06Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/insects-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/insect/search

Returns a list of insect IDs (and optionally full records) that match the supplied filters. All filters are combined with AND logic.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `insectIDs` | int | No | Filter by one or more insect IDs (primary key). |
| `insectID` | int | No | Filter by a specific insect ID (singular alias). |
| `officeIDs` | int | No | Filter by one or more office IDs. |
| `visible` | int | No | Filter by visibility: `1` = visible, `0` = hidden. |
| `includeData` | bool | No | If `1`, return full records in addition to IDs. **Limited to 1,000 rows per request.** |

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
  "endpoint": "insect",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "insectIDs": [101, 102],
  "propertyName": "insectIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "insectIDsNoDataExported": [],
  "insects": [
    {
      "insectID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "insects"
}
```
