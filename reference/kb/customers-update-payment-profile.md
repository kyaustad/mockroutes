---
title: "Update Payment Profile"
slug: "customers-update-payment-profile"
updated: 2026-10-16T22:30:01Z
published: 2026-10-16T22:30:01Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/customers-update-payment-profile"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update Payment Profile

## 9. Update Payment Profile

POST
    /api/customer/updatePaymentProfile

Updates the billing information on an existing payment profile for a customer. This endpoint modifies billing address details only — it does not change the underlying payment token or card details.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `customerID` | int | Yes | The customer whose payment profile billing information will be updated. |
| `billingName` | string | No | Full name on the billing account. |
| `billingAddress1` | string | No | Billing street address. |
| `billingCity` | string | No | Billing city. |
| `billingState` | string | No | Billing state. |
| `billingZip` | int | No | Billing ZIP code. |
| `billingCountryID` | string | No | Two-letter billing country code. |

### Response

Returns the updated payment profile object with the same structure as `createPaymentProfile`:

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
  "requestAction": "updatePaymentProfile",
  "endpoint": "customer",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the customerID of the affected record
  "propertyName": "result"
}}
```
