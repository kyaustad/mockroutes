---
title: "Create Payment Profile"
slug: "customers-create-payment-profile"
updated: 2026-10-16T22:30:01Z
published: 2026-10-16T22:30:01Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/customers-create-payment-profile"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create Payment Profile

## 8. Create Payment Profile

POST
    /api/customer/createPaymentProfile

Creates a new payment profile for a customer using a tokenized credit card or ACH reference from your payment processor (Braintree, Element, or NMI). The token must be obtained from the processor's client-side tokenization flow before calling this endpoint.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `customerID` | int | Yes | The customer to attach this payment profile to. |
| `CreditCardToken` | string | Conditional | Payment token (nonce) from the processor. **Required for Braintree and Element.** Not required for NMI. |
| `CreditCardTokenID` | string | Conditional | Payment token ID from the processor. **Required for Braintree and NMI.** Not required for Element. |

**Processor-Specific Requirements**
    The required token parameters depend on which payment processor the office uses:  

    • **Braintree:** Both `CreditCardToken` and `CreditCardTokenID` are required.  

    • **Element:** Only `CreditCardToken` is required.  

    • **NMI:** Only `CreditCardTokenID` is required.
  

### Response

Returns the newly created payment profile object:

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
  "requestAction": "createPaymentProfile",
  "endpoint": "customer",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the customerID of the affected record
  "propertyName": "result"
}}
```
