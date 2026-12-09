---
title: "Search / List"
slug: "payment-profiles-search-list"
updated: 2026-10-16T22:30:08Z
published: 2026-10-16T22:30:08Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/payment-profiles-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/paymentProfile/search

Returns a list of payment profile IDs (and optionally full records) matching the supplied filters. All filters are combined with AND logic. Results are ordered by `paymentProfileID ASC` and limited to 50,000 IDs per request.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `paymentProfileIDs` | int \| int[] | No | Filter by one or more payment profile IDs. Accepts a single ID or a comma-separated list. |
| `customerIDs` | int \| int[] | No | Filter to payment profiles belonging to specific customers. |
| `officeIDs` | int \| int[] | No | Filter to payment profiles belonging to customers in specific offices. |
| `dateCreated` | date | No | Filter by the date the payment profile was created. Supports range syntax (e.g., `YYYY-MM-DD`). |
| `dateUpdated` | date | No | Filter by the date the payment profile was last updated. |
| `status` | int | No | Filter by profile status: `-1` = soft deleted, `0` = empty, `1` = valid, `2` = invalid, `3` = expired, `4` = last transaction failed. |
| `billingState` | string | No | Filter by the billing state/province on the payment profile. |
| `billingZip` | string | No | Filter by the billing ZIP/postal code. |
| `paymentMethod` | int | No | Filter by payment type: `1` = credit card, `2` = ACH. |
| `gateway` | string | No | Filter by payment gateway: `authorize`, `nmi`, `brain`, `element`, `payrix`. |
| `cardType` | string | No | Filter by card brand (credit card profiles only): e.g., `Visa`, `Mastercard`. |
| `includeData` | bool | No | If `1`, return full payment profile records in addition to IDs. **Limited to 1,000 rows per request.** |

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
  "endpoint": "paymentProfile",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "paymentProfileIDs": [101, 102],
  "propertyName": "paymentProfileIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "paymentProfileIDsNoDataExported": [],
  "paymentProfiles": [
    {
      "paymentProfileID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "paymentProfiles"
}
```
