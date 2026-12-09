---
title: "Search / List"
slug: "access-controls-search-list"
updated: 2026-10-16T22:29:56Z
published: 2026-10-16T22:29:56Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/access-controls-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/accessControl/search

Returns a list of employee IDs (and optionally full access control records) matching the supplied filters. All filters are combined with AND logic.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `employeeID` | int | No | Filter by a single employee ID. |
| `employeeIDs` | array<int> | No | Filter by multiple employee IDs. |
| `accessControlProfileID` | int | No | Filter by access control profile. `0` = custom per-user profiles only. |
| `accessControlProfileIDs` | array<int> | No | Filter by multiple access control profile IDs. |
| `admin` | int | No | Filter by administrator flag (`1` or `0`). |
| `officeID` | int | No | Filter by a single office ID. |
| `officeIDs` | array<int> | No | Filter by multiple office IDs. |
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
  "endpoint": "accessControl",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "accessControlIDs": [101, 102],
  "propertyName": "accessControlIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "accessControlIDsNoDataExported": [],
  "accessControls": [
    {
      "employeeID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "accessControls"
}
```
