---
title: "Search / List"
slug: "offices-search-list"
updated: 2026-10-16T22:30:06Z
published: 2026-10-16T22:30:06Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/offices-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/office/search

Returns a list of office IDs (and optionally full records) matching the supplied filters. All filters are combined with AND logic. Results are ordered by `officeID ASC` and grouped by `officeID`. Only offices with `officeID &gt; 0` are returned (system/internal offices are excluded).

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `officeID` | int | No | Filter to a specific office by its primary key. Accepts a single integer value. Use this when you know the exact office you want to retrieve. |
| `companyID` | int | No | Filter to all offices belonging to a specific company. Useful for multi-office companies to retrieve the complete list of branch locations. |
| `includeData` | bool | No | If `1`, return full office records (all fields from the data model) in addition to IDs. If `0` or omitted, only IDs are returned. **Limited to 1,000 rows per request** when data is included. |

**No Filters Required**
    All search parameters are optional. Calling the endpoint with no filters returns all office IDs accessible to your API credentials, up to the 50,000 result limit.
  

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
  "endpoint": "office",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "officeIDs": [101, 102],
  "propertyName": "officeIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "officeIDsNoDataExported": [],
  "offices": [
    {
      "officeID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "offices"
}
```
