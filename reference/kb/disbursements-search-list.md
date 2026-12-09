---
title: "Search / List"
slug: "disbursements-search-list"
updated: 2026-10-16T22:30:03Z
published: 2026-10-16T22:30:03Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/disbursements-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/disbursement/search

Returns a list of disbursement IDs (and optionally full records) that match the supplied filters. All filters are combined with AND logic. The search is limited to 50,000 IDs.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `gatewayDisbursementIDs` | int\|array | No | Filter by specific disbursement primary key(s). |
| `gatewayDisbursementID` | int | No | Alias for `gatewayDisbursementIDs` (single value). |
| `dateCreated` | date | No | Filter by the date the disbursement was created. |
| `dateUpdated` | date | No | Filter by the date the disbursement was last updated. |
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
  "endpoint": "disbursement",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "disbursementIDs": [101, 102],
  "propertyName": "disbursementIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "disbursementIDsNoDataExported": [],
  "disbursements": [
    {
      "gatewayDisbursementID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "disbursements"
}
```
