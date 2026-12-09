---
title: "Search / List"
slug: "payments-search-list"
updated: 2026-10-16T22:30:08Z
published: 2026-10-16T22:30:08Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/payments-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/payment/search

Returns a list of payment IDs (and optionally full records) matching the supplied filters. All filters are combined with AND logic. Results are ordered by `paymentID ASC` and limited to 50,000 IDs per request.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `officeIDs` | int \| int[] | No | Filter to payments belonging to one or more specific offices. Accepts a single ID or an array of IDs. |
| `paymentIDs` | int \| int[] | No | Return specific payments by their unique identifiers. |
| `customerIDs` | int \| int[] | No | Filter to payments belonging to one or more customers. |
| `amount` | double | No | Filter to payments matching an exact dollar amount. |
| `date` | date | No | Filter to payments recorded on a specific date or date range (`YYYY-MM-DD`). When this filter is used, a date index hint is applied for improved query performance. |
| `paymentMethod` | int | No | Filter by payment method. `0` = Coupon, `1` = Cash, `2` = Check, `3` = Credit Card, `4` = ACH, `5` = Credit Memo. |
| `status` | int | No | Filter by payment status. `0` = Unsuccessful, `1` = Successful, `2` = Void, `3` = In Dispute, `4` = Disputed - Won, `5` = Disputed - Lost, `6` = Disputed - Closed, `7` = ACH Return. **Note:** Filtering by `status = 2` returns voided payments, not refunds. To find refunds, use the `originalPaymentID` filter instead. |
| `dateApplied` | date | No | Filter to payments that were applied to an invoice on a specific date. This triggers a join to the applied payments table. |
| `employeeID` | int | No | Filter to payments recorded by a specific employee. |
| `originalPaymentID` | int | No | Filter to refund/reversal records linked to a specific original payment. **This is the recommended way to detect refunds.** Query with this filter to find all reversal records for a given payment; if results are returned, the payment has been partially or fully refunded. The reversal records have negative `amount` values — sum them to calculate the total refunded. Works for all payment methods including coupons (`paymentMethod = 0`). |
| `dateUpdated` | date | No | Filter to payments last updated on a specific date or date range. Useful for incremental syncs. |
| `subscriptionID` | int | No | Filter to payments limited to a specific subscription. |
| `subscriptionIDs` | int \| int[] | No | Alias for `subscriptionID`. Accepts an array of subscription IDs. |
| `includeData` | bool | No | If `1`, return full payment records in addition to IDs. **Limited to 1,000 rows per request.** |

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
  "endpoint": "payment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "paymentIDs": [101, 102],
  "propertyName": "paymentIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "paymentIDsNoDataExported": [],
  "payments": [
    {
      "paymentID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "payments"
}
```
