---
title: "Create Write-Off"
slug: "payments-create-write-off"
updated: 2026-10-16T22:30:08Z
published: 2026-10-16T22:30:08Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/payments-create-write-off"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create Write-Off

## 8. Create Write-Off

POST
    /api/payment/createWriteoff

Creates a coupon-type payment to write off a customer's outstanding balance. This is used to forgive uncollectable debt or apply courtesy credits. The write-off is recorded as a coupon payment with the `writeOff` flag set, and any excess amount is applied to the customer's account balance.

**How Write-Offs Work**
    A write-off is internally processed as a coupon payment. It reduces the customer's outstanding balance and is flagged separately from regular payments so it can be tracked and reported distinctly.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `customerID` | int | Yes | The customer whose balance is being written off. Must belong to an office accessible by your API credentials. |
| `amount` | number | Yes | The dollar amount to write off. Rounded to two decimal places using half-down rounding. |
| `couponNumber` | string | No | An arbitrary reference code attached to the coupon. Useful for tracking write-off approvals or external reference numbers. Defaults to empty string. |
| `couponDescription` | string | No | A description explaining why the write-off was applied. Stored with the coupon record for audit purposes. Defaults to empty string. |
| `notes` | string | No | Additional notes for this write-off, stored in the `customerNotes` field of the payment record. Defaults to empty string. |

### Business Rules

- The `customerID` must belong to an office accessible by your API credentials.
- The amount is rounded to two decimal places using `PHP_ROUND_HALF_DOWN` rounding.
- The write-off is processed as a coupon payment with `writeOff=1`, `officePayment=0`, and `collectionPayment=0`.
- Excess write-off amounts are automatically applied to the customer's account balance.
- The `paymentSource` is recorded as `API`.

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
  "requestAction": "createWriteoff",
  "endpoint": "payment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the paymentID of the affected record
  "propertyName": "result"
}}
```
