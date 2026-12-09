---
title: "Search / List"
slug: "payment-prioritys-search-list"
updated: 2026-10-16T22:30:08Z
published: 2026-10-16T22:30:08Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/payment-prioritys-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/paymentPriority/search

Returns a list of payment priority IDs (and optionally full records) that match the supplied filters. All filters are combined with AND logic.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `paymentPriorityIDs` | int | No | Filter by one or more payment priority primary keys (array supported). |
| `paymentID` | int | No | Filter by the payment that the priority belongs to. |
| `limitType` | string | No | Filter by limit type. Values: `TI`, `SU`, `CU`, `CY`. |
| `referenceID` | int | No | Filter by reference ID. |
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
  "endpoint": "paymentPriority",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "paymentPriorityIDs": [101, 102],
  "propertyName": "paymentPriorityIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "paymentPriorityIDsNoDataExported": [],
  "paymentPrioritys": [
    {
      "paymentPriorityID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "paymentPrioritys"
}
```
