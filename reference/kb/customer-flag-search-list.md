---
title: "Search / List"
slug: "customer-flag-search-list"
updated: 2026-10-16T22:30:01Z
published: 2026-10-16T22:30:01Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/customer-flag-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/customerFlag/search

Returns a list of **customer IDs** that have at least one matching flag. All filters are combined with AND logic. Results are ordered by `customerID ASC` and limited to 50,000 rows.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `customerIDs` | array<int> | No | Filter to flags belonging to specific customers. Pass as a comma-separated list or array of customer IDs. |
| `customerFlags` | string / array | No | Limit results to customers with specific flags. Accepts user-defined generic flag codes or system flags: `paidInFull`, `switchOver`, `purpleDragon`, `pendingCancellation`, `prefersPaper`, `collectionsStage`. |
| `includeData` | bool | No | If `1`, return full flag records in addition to IDs. **Limited to 1,000 rows per request.** |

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
  "endpoint": "customerFlag",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "customerIDs": [101, 102],
  "propertyName": "customerIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "customerIDsNoDataExported": [],
  "customerFlags": [
    {
      "customerID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "customerFlags"
}
```
