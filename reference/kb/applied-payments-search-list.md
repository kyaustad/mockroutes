---
title: "Search / List"
slug: "applied-payments-search-list"
updated: 2026-10-16T22:29:56Z
published: 2026-10-16T22:29:56Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/applied-payments-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/appliedPayment/search

Returns a list of applied payment IDs (and optionally full records) matching the supplied filters. All filters are combined with AND logic.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `appliedPaymentID` | int | No | Filter by a single applied payment ID. |
| `appliedPaymentIDs` | array<int> | No | Filter by multiple applied payment IDs. |
| `officeID` | int | No | Filter by a single office ID. |
| `officeIDs` | array<int> | No | Filter by multiple office IDs. |
| `paymentID` | int | No | Filter by a single parent payment ID. |
| `paymentIDs` | array<int> | No | Filter by multiple parent payment IDs. |
| `ticketID` | int | No | Filter by a single ticket (invoice) ID. |
| `ticketIDs` | array<int> | No | Filter by multiple ticket IDs. |
| `customerID` | int | No | Filter by a single customer ID. |
| `customerIDs` | array<int> | No | Filter by multiple customer IDs. |
| `dateApplied` | date | No | Filter by application date. Supports date range syntax. |
| `dateUpdated` | date | No | Filter by last-updated date. Supports date range syntax. |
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
  "endpoint": "appliedPayment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "appliedPaymentIDs": [101, 102],
  "propertyName": "appliedPaymentIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "appliedPaymentIDsNoDataExported": [],
  "appliedPayments": [
    {
      "appliedPaymentID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "appliedPayments"
}
```
