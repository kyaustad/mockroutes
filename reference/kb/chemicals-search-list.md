---
title: "Search / List"
slug: "chemicals-search-list"
updated: 2026-10-16T22:29:57Z
published: 2026-10-16T22:29:57Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/chemicals-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/chemical/search

Returns a list of chemical IDs (and optionally full records) that match the supplied filters. All filters are combined with AND logic. Results are ordered by `chemicalID ASC` and limited to 50,000 IDs per request.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `chemicalIDs` | int \| array<int> | No | Filter to one or more specific chemical IDs. Accepts a single integer or an array of integers. |
| `officeIDs` | int \| array<int> | No | Filter to chemicals belonging to specific offices. Pass `0` to return chemicals across all authorized offices. Defaults to the offices associated with your API credentials. |
| `name` | string | No | Filter by chemical name. Supports exact match by default; use operator syntax for partial matching (e.g., `{"operator": "LIKE", "value": "%Termidor%"}`). |
| `visible` | string | No | Filter by visibility status. Pass `1` to return only visible chemicals, `0` for hidden chemicals. |
| `includeData` | bool | No | If `1`, return full records (including all fields, `targetIssues`, and `activeIngredients`) in addition to IDs. **Limited to 1,000 records per request** when enabled. |

**Operator Syntax**
    Filters support advanced operator syntax for flexible matching. Instead of a plain value, pass an object with `operator` and `value` keys. Supported operators include: `=`, `!=`, `&gt;`, `&lt;`, `&gt;=`, `&lt;=`, `LIKE`, `IN`, `NOT IN`, `BETWEEN`.
  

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
  "endpoint": "chemical",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "chemicalIDs": [101, 102],
  "propertyName": "chemicalIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "chemicalIDsNoDataExported": [],
  "chemicals": [
    {
      "chemicalID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "chemicals"
}
```
