---
title: "Search / List"
slug: "doors-search-list"
updated: 2026-10-29T16:46:13Z
published: 2026-10-29T16:46:13Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/doors-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/door/search

Returns a list of door IDs (and optionally full records) that match the supplied filters. All filters are combined with AND logic.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `doorID` | int | No | Filter by a specific door ID. |
| `lat` | decimal | No | Filter by exact latitude. |
| `lng` | decimal | No | Filter by exact longitude. |
| `employeeID` | int | No | Filter by the employee who knocked the door. |
| `centerLat` | decimal | No | Latitude of search radius center. Must be used with `centerLng`. Default radius is 50 miles. |
| `centerLng` | decimal | No | Longitude of search radius center. Must be used with `centerLat`. Default radius is 50 miles. |
| `searchDistance` | int | No | Size in miles of the search grid when using `centerLat`/`centerLng`. Defaults to 50 miles. |
| `dateCreated` | date | No | Filter by creation date (alias of `timeCreated`). |
| `timeCreated` | date | No | Filter by the timestamp when the door record was created. |
| `dateUpdated` | date | No | Filter by the date the door was last updated. |
| `officeIDs` | int | No | Filter by one or more office IDs. |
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
  "endpoint": "door",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "doorIDs": [101, 102],
  "propertyName": "doorIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "doorIDsNoDataExported": [],
  "doors": [
    {
      "doorID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "doors"
}
```
