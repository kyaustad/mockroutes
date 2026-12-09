---
title: "Search / List"
slug: "gl-accounts-search-list"
updated: 2026-10-16T22:30:04Z
published: 2026-10-16T22:30:04Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/gl-accounts-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/glAccount/search

Returns a list of GL account IDs (and optionally full records) that match the supplied filters. All filters are combined with AND logic.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `glAccountIDs` | int | No | Filter by one or more GL account IDs. |
| `glAccountID` | int | No | Filter by a specific GL account ID (singular alias). |
| `glNumber` | int | No | Filter by GL account number. |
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
  "endpoint": "glAccount",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "glAccountIDs": [101, 102],
  "propertyName": "glAccountIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "glAccountIDsNoDataExported": [],
  "glAccounts": [
    {
      "glAccountID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "glAccounts"
}
```
