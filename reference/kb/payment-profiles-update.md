---
title: "Update"
slug: "payment-profiles-update"
updated: 2026-10-16T22:30:08Z
published: 2026-10-16T22:30:08Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/payment-profiles-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 7. Update

POST
    /api/paymentProfile/update

Modifies an existing payment profile. Pass only the fields you wish to change along with the required `paymentProfileID`. Updates are synchronized with the payment gateway (e.g., updating expiration date on Element will push the change to Element). Fields not provided in the request retain their existing values.

**Gateway Synchronization**
    Updates to billing information and card expiration are pushed to the remote payment gateway. If the gateway synchronization fails, the API may return a partial success response containing both the `paymentProfileID` and the gateway error details. Always check the `success` flag in the response.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `paymentProfileID` | int | Yes | Primary key of the payment profile to update. The profile's customer must belong to one of your API-authorized offices. |
| Billing Address |
| `billingFName` | string | No | Billing first name. |
| `billingLName` | string | No | Billing last name. |
| `billingAddress1` | string | No | Primary billing street address. |
| `billingAddress2` | string | No | Secondary billing address line. |
| `billingCity` | string | No | Billing city. |
| `billingState` | string | No | Billing state or province abbreviation. |
| `billingZip` | int | No | Billing ZIP or postal code. |
| `billingCountryID` | string | No | Country code for billing address. |
| `billingEmail` | string | No | Email address associated with the billing account. |
| Credit Card Expiration (CC profiles only) |
| `expMonth` | int | No | Updated expiration month (2-digit, e.g., `03`). If omitted, the existing value is retained. |
| `expYear` | int | No | Updated expiration year (2-digit, e.g., `27` for 2027). If omitted, the existing value is retained. |
| ACH Details (ACH profiles only) |
| `accountNumber` | string | No | Updated bank account number. |
| `routingNumber` | string | No | Updated bank routing number. |
| Additional Options |
| `autopay` | int | No | Set to `1` to enable autopay using this profile. Set to `0` to disable autopay *if this profile is currently the autopay profile*. When set to `0` and this is the customer's active autopay profile, both `aPay` and `autoPayPaymentProfileID` are cleared on the customer record. |
| `paymentHoldDate` | date | No | Updated hold date for suspended payments (`YYYY-MM-DD`). |

### Response (Success)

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
  "requestAction": "update",
  "endpoint": "paymentProfile",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the paymentProfileID of the affected record
  "propertyName": "result"
}}
```

### Response (Gateway Sync Failure)

When gateway synchronization fails, the API returns a top-level `success: true` (the API call itself completed) but exposes a `paymentProfileID` field alongside a nested `result` object that carries the gateway response, including its own `success: false` and a `messages` array describing the failure. Always check `result.success`, not just the top-level `success`.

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
  "requestAction": "update",
  "endpoint": "paymentProfile",
  "success": true,
  "processingTime": "45 milliseconds",
  "count": 1,
  "paymentProfileID": 101,
  "result": {
    "success": false,
    "messages": [
      { "text": "Gateway error: Card declined", "color": "#990000" }
    ],
    "result": 101   // paymentProfileID echoed inside result for dataLink consistency
  },
  "propertyName": "result"
}
```
