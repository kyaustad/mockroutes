---
title: "Create Refund"
slug: "payments-create-refund"
updated: 2026-10-16T22:30:08Z
published: 2026-10-16T22:30:08Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/payments-create-refund"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create Refund

## 7. Create Refund

POST
    /api/payment/createRefund

Issues a refund against a previously successful payment. The refund can be processed through the payment gateway or recorded as an off-platform reversal. Partial refunds are supported by specifying an `amount` less than the original payment.

**Office Ownership**
    The original payment must belong to an office accessible by your API credentials. If not, the request will be rejected.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `paymentID` | int | Yes | The ID of the original payment to refund. Must be a successful payment belonging to your office. |
| `amount` | number | No | The amount to refund. Defaults to the full original payment amount if omitted or set to `0`. For partial refunds, specify a value less than the original amount. |
| `skipProcessing` | int | No | Set to `1` to record the refund without processing it through the payment gateway (e.g., when the refund was already processed externally). Defaults to `0` (process through gateway). When `1`, the system creates a reversal record instead of a gateway refund. |
| `notes` | string | No | A description for this refund. If provided, a billing note is also created on the customer's account. Defaults to empty string. |

### Business Rules

- The original `paymentID` must belong to the authenticated office.
- If `amount` is omitted or zero, the full original payment amount is refunded.
- When `skipProcessing=1`, the refund action is recorded as a "reverse" rather than a gateway "refund".
- If refund notes are provided, a billing note (`contactType = billing note`) is automatically created on the customer's account with the same text.
- If the gateway declines the refund, the error message from the processor is returned.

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
  "requestAction": "createRefund",
  "endpoint": "payment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the paymentID of the affected record
  "propertyName": "result"
}}
```
