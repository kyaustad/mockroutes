---
title: "Search / List"
slug: "licenses-search-list"
updated: 2026-10-16T22:30:06Z
published: 2026-10-16T22:30:06Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/licenses-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/license/search

Returns a list of license IDs (and optionally full records) that match the supplied filters. All filters are combined with AND logic. Results are ordered by `licenseID ASC` and limited to 50,000 rows.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `licenseIDs` | array<int> | No | Filter to specific license IDs. Pass one or more `licenseID` values. |
| `employeeIDs` | array<int> | No | Filter to licenses belonging to specific employees. Pass one or more `employeeID` values. |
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
  "endpoint": "license",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "licenseIDs": [101, 102],
  "propertyName": "licenseIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "licenseIDsNoDataExported": [],
  "licenses": [
    {
      "licenseID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "licenses"
}
```
