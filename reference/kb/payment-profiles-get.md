---
title: "Get"
slug: "payment-profiles-get"
updated: 2026-10-16T22:30:08Z
published: 2026-10-16T22:30:08Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/payment-profiles-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/paymentProfile/get

Retrieves a single payment profile by its `paymentProfileID`. Returns the full record including billing details, gateway information, and payment retry metadata. The customer must belong to one of the offices associated with your API credentials.

Pass `includeConveniencePayment=1` to nest any linked convenience payment plans into the response. See [Conditional / Optional Fields](/apidocs/payment-profiles-get#data-model) for the shape of each plan.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `paymentProfileID` | int | Yes | The primary key of the payment profile to retrieve. |
| `includeConveniencePayment` | int | No | Set to `1` to include linked convenience payment plans on each returned payment profile. The plans are nested under the `conveniencePaymentPlans` key. Defaults to off. |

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
  "requestAction": "get",
  "endpoint": "paymentProfile",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "paymentProfiles": [
    {
      "paymentProfileID": "101",
      /* ... full record fields per data model ... */
      /* When includeConveniencePayment=1 is sent, the response also contains: */
      "conveniencePaymentPlans": [
        {
          "conveniencePaymentPlanID": 42,
          "customerID": 5001,
          "officeID": 1,
          "active": 1,
          "title": "Monthly Plan",
          "paymentProfileID": 101,
          "frequency": 30,
          "nextChargeDate": "2026-06-15 09:00:00",
          "nextChargeAmount": "125.00",
          "endDate": null,
          "includeInitialInvoices": 1,
          "dateCreated": "2026-01-10 14:22:31",
          "dateUpdated": "2026-05-15 08:14:02",
          "createdBy": 12,
          "updatedBy": 12
        }
      ]
    }
  ],
  "propertyName": "paymentProfiles"
}}
```
