---
title: "Search / List"
slug: "regions-search-list"
updated: 2026-10-16T22:30:08Z
published: 2026-10-16T22:30:08Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/regions-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/region/search

Returns a list of region IDs (and optionally full records) that match the supplied filters. All filters are combined with AND logic. Results are ordered by `regionID ASC`.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `regionIDs` | int | No | Filter by one or more region primary keys. Pass a single value or a comma-separated list. |
| `officeIDs` | int | No | Filter to regions belonging to a specific office. Pass a single value or a comma-separated list. |
| `description` | string | No | Filter by region description. Matches the exact string value. |
| `created` | date | No | Filter by the date/time the region was created. |
| `deleted` | date | No | Filter by the date/time the region was deleted. Use to find soft-deleted regions. |
| `type` | string | No | Filter by region type classification. |
| `active` | string | No | Filter by active status. Pass `1` for active regions, `0` for inactive. |
| `includeData` | bool | No | If `1`, return full records in addition to IDs. **Data is limited to 1,000 rows per request.** |

**ID Limit**
    The search endpoint returns up to 50,000 matching region IDs. If you need full data for more than 1,000 regions, retrieve the IDs first, then paginate calls to `getData` in batches of up to 1,000.
  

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
  "endpoint": "region",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "regionIDs": [101, 102],
  "propertyName": "regionIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "regionIDsNoDataExported": [],
  "regions": [
    {
      "regionID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "regions"
}
```
