---
title: "Search / List"
slug: "data-links-search-list"
updated: 2026-10-16T22:30:01Z
published: 2026-10-16T22:30:01Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/data-links-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/dataLink/search

Returns a list of data link IDs (and optionally full records) that match the supplied filters. All filters are combined with AND logic. Results are ordered by `dataLinkID ASC` and limited to 50,000 rows.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `dataLinkID` | int | No | Filter by a specific data link primary key. |
| `dataLinkIDs` | array<int> | No | Filter by multiple data link IDs. Pass as a JSON array, e.g. `[11,23,396]`. |
| `officeID` | int | No | Filter to data links belonging to a specific office. |
| `officeIDs` | array<int> | No | Filter to data links belonging to multiple offices. |
| `dataLinkKey` | int | No | Filter by the FieldRoutes entity primary key (e.g., a specific `customerID`). |
| `dataLinkAlias` | string | No | Filter by the external system identifier. |
| `dataLinkType` | string | No | Filter by model type (e.g., `customer`, `ticket`, `subscription`). |
| `dateUpdated` | date | No | Filter to data links updated on or after this date (`YYYY-MM-DD`). Useful for incremental sync operations. |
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
  "endpoint": "dataLink",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "dataLinkIDs": [101, 102],
  "propertyName": "dataLinkIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "dataLinkIDsNoDataExported": [],
  "dataLinks": [
    {
      "dataLinkID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "dataLinks"
}
```
