---
title: "Search / List"
slug: "disbursement-items-search-list"
updated: 2026-10-16T22:30:03Z
published: 2026-10-16T22:30:03Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/disbursement-items-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/disbursementItem/search

Returns a list of disbursement item IDs (and optionally full records) that match the supplied filters. All filters are combined with AND logic. The search is limited to 50,000 IDs.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `gatewayDisbursementEntryIDs` | int\|array | No | Filter by specific disbursement item primary key(s). |
| `gatewayDisbursementEntryID` | int | No | Alias for `gatewayDisbursementEntryIDs` (single value). |
| `gatewayDisbursementID` | int | No | Filter by the parent disbursement ID to retrieve all items within a specific disbursement. |
| `dateCreated` | date | No | Filter by the date the item was created. |
| `dateUpdated` | date | No | Filter by the date the item was last updated. |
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
  "endpoint": "disbursementItem",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "disbursementItemIDs": [101, 102],
  "propertyName": "disbursementItemIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "disbursementItemIDsNoDataExported": [],
  "disbursementItems": [
    {
      "gatewayDisbursementEntryID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "disbursementItems"
}
```
