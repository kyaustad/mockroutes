---
title: "Delete"
slug: "payment-profiles-delete"
updated: 2026-10-16T22:30:08Z
published: 2026-10-16T22:30:08Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/payment-profiles-delete"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Delete

## 8. Delete

POST
    /api/paymentProfile/delete

Deletes a payment profile. The profile is removed from the payment gateway and soft-deleted in the FieldRoutes database. If the deleted profile is the customer's active autopay profile, autopay is automatically disabled on the customer record (`aPay` and `autoPayPaymentProfileID` are cleared).

**Irreversible**
    Deleting a payment profile removes it from both FieldRoutes and the payment gateway. This cannot be undone. The customer will need to re-enter their payment information to create a new profile. Verify the target profile before calling this endpoint.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `paymentProfileID` | int | Yes | Primary key of the payment profile to delete. The profile's customer must belong to one of your API-authorized offices. |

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
  "requestAction": "delete",
  "endpoint": "paymentProfile",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```
