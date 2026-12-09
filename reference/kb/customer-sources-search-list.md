---
title: "Search / List"
slug: "customer-sources-search-list"
updated: 2026-10-16T22:30:01Z
published: 2026-10-16T22:30:01Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/customer-sources-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/customerSource/search

Returns a list of source IDs (and optionally full records) matching the supplied filters. All filters are combined with AND logic. Results are ordered by `sourceID ASC` and limited to 50,000 IDs per request.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `sourceID` | int | No | Filter by a specific source primary key. |
| `sourceIDs` | int \| array | No | Filter by one or more source IDs. Alias for `sourceID`; supports array syntax for multiple values. |
| `customerSourceID` | int | No | Alias for `sourceID`. Provided for convenience when cross-referencing from Customer records. |
| `officeID` | int | No | Filter to sources belonging to a specific office. |
| `officeIDs` | int \| array | No | Filter by one or more office IDs. Pass `0` to return sources for all offices accessible to your API key. Defaults to the authenticated office plus global sources (`officeID = -1`). |
| `source` | string | No | Filter by the source name. Exact match. |
| `salesRoutesDefault` | int | No | Filter by mobile app default status. Pass `1` to return only the default source. |
| `visible` | string | No | Filter by visibility status of the source. |
| `systemReserved` | int | No | Filter by system-protected status. Pass `1` for system-reserved sources only, `0` for editable sources only. |
| `subSourceRequired` | int | No | Filter by whether a sub-source is required. Pass `1` to return only sources that require a sub-source. |
| `includeData` | bool | No | If `1`, return full records in addition to IDs. **Data export is limited to 1,000 rows per request.** IDs beyond this limit are returned in the `idsNoDataExported` array. |

**Office Scoping Behavior**
    If `officeIDs` is not provided, the search is automatically scoped to your API key's default office plus global sources (`officeID = -1`). For global API keys, pass `officeIDs=0` to query across all offices.
  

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
  "endpoint": "customerSource",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "customerSourceIDs": [101, 102],
  "propertyName": "customerSourceIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "customerSourceIDsNoDataExported": [],
  "customerSources": [
    {
      "sourceID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "customerSources"
}
```

### Business Rules

- The maximum number of IDs returned by a single search is **50,000**.
- When `includeData=1`, full record data is limited to **1,000 rows**. Any remaining IDs are placed in `idsNoDataExported`. Use the `getData` endpoint to retrieve data for those IDs in subsequent calls.
- All filter parameters are combined with AND logic. Providing multiple filters narrows the result set.
- Non-global API keys are restricted to their assigned offices. Attempting to query offices outside your scope will return results only for the intersection of requested and permitted offices.
