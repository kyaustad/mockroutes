---
title: "Search / List"
slug: "cancellation-reasons-search-list"
updated: 2026-10-16T22:29:57Z
published: 2026-10-16T22:29:57Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/cancellation-reasons-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/cancellationReason/search

Returns a list of cancellation reason IDs (and optionally full records) matching the supplied filters. All filters are combined with AND logic. Results are ordered by `reasonID ASC` with a maximum of 50,000 IDs returned.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `reasonIDs` | int \| int[] | No | Filter by one or more cancellation reason IDs. Accepts a single integer or an array of integers. Supports operator syntax (e.g. `{"operator": "IN", "value": [1, 2, 3]}`). |
| `reasonID` | int | No | Filter by a single cancellation reason ID. Alias for `reasonIDs` when querying a single value. |
| `officeIDs` | int \| int[] | No | Filter to cancellation reasons belonging to specific offices. Pass `0` to return reasons for all offices the API key has access to. Defaults to the authenticated office plus global reasons (`officeID = -1`). |
| `officeID` | int | No | Filter to a single office. Alias for `officeIDs` when querying a single value. |
| `visible` | int | No | Filter by visibility status. Pass `1` to return only visible reasons, or `0` to return only hidden reasons. Omit to return all. |
| `includeData` | bool | No | If `1`, return full records in addition to IDs. **Limited to 1,000 rows per request.** IDs beyond this limit are returned in the `idsNoDataExported` array. |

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
  "endpoint": "cancellationReason",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "cancellationReasonIDs": [101, 102],
  "propertyName": "cancellationReasonIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "cancellationReasonIDsNoDataExported": [],
  "cancellationReasons": [
    {
      "reasonID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "cancellationReasons"
}
```

**Data Limit**
    When `includeData=1`, only the first 1,000 matching records include full data. Any remaining IDs are listed in the `idsNoDataExported` array. Use the `get` endpoint to retrieve full data for those records individually.
