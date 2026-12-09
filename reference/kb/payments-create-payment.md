---
title: "Create Payment"
slug: "payments-create-payment"
updated: 2026-10-16T22:30:08Z
published: 2026-10-16T22:30:08Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/payments-create-payment"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create Payment

## 6. Create Payment

POST
    /api/payment/create

Creates a new payment for a customer. Depending on the `doCharge` flag, the payment can either be processed through the FieldRoutes payment gateway (for credit card and ACH) or recorded as an already-completed offline payment.

**Online vs. Offline Payments**
    Set `doCharge=1` to process a live charge through the configured payment gateway. This only works for `paymentMethod=3` (Credit Card) or `paymentMethod=4` (ACH). For cash, check, and coupon payments, set `doCharge=0` to record the payment without gateway processing.
  **Ticket and Subscription Exclusivity**
    A payment cannot be simultaneously assigned to both a `ticketID` and a `subscriptionID`. If both are provided, the API will return an error. Omit both to apply the payment to the customer's general account balance.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `doCharge` | int | Yes | `1` = process the payment through the FieldRoutes payment gateway. `0` = record the payment as already completed (offline). When `1`, only Credit Card (`3`) and ACH (`4`) are allowed. |
| `paymentMethod` | int | Yes | The payment method. `0` = Coupon, `1` = Cash, `2` = Check, `3` = Credit Card, `4` = ACH. Only `3` and `4` are valid when `doCharge=1`. |
| `customerID` | int | Yes | The customer to associate the payment with. Must belong to an office accessible by your API credentials. |
| `amount` | number | Yes | The payment amount in dollars (e.g., `149.99`). |
| `employeeID` | int | No | The employee to associate with the payment. Defaults to `0` (system/API) if not provided. |
| `notes` | string | No | A description or memo for this payment. Defaults to empty string. |
| `ticketID` | int | No | Limit the payment to a specific invoice/ticket. The ticket must belong to the specified customer. Cannot be used with `subscriptionID`. |
| `subscriptionID` | int | No | Limit the payment to a specific subscription. The subscription's `billToAccountID` must match the `customerID`. Cannot be used with `ticketID`. |
| `paymentProfileID` | int | No | Use a specific saved payment profile (stored card or bank account) for the charge. The profile must be owned by the specified customer or their bill-to account. |
| `status` | int | No | Only applies when `doCharge=0`. Set to `0` to record a failed payment, or `1` for a successful payment. Defaults to `1`. |
| `cardType` | string | No | Only applies when `doCharge=0`. The card brand (e.g., `Visa`, `Mastercard`, `Amex`, `Discover`). Stored for reporting purposes. |
| `lastFour` | string | No | Only applies when `doCharge=0`. The last four digits of the card or account processed externally. |

### Business Rules

- When `doCharge=1`, only `paymentMethod` values `3` (Credit Card) and `4` (ACH) are permitted. Other methods will throw an error.
- If both `ticketID` and `subscriptionID` are provided and non-zero, the request is rejected.
- When a `subscriptionID` is specified, ownership is validated — the subscription's `billToAccountID` must match the provided `customerID`.
- When a `ticketID` is specified, ownership is validated — the ticket must belong to the same office and customer.
- When a `paymentProfileID` is specified, the system verifies it belongs to the customer or the customer's bill-to account.
- The payment date is automatically set to the current server time.
- When `doCharge=0` and `status=0`, a failed payment record is created (amount recorded as `0` with the attempted amount stored in `appliedAmount`).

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
  "requestAction": "create",
  "endpoint": "payment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the paymentID of the affected record
  "propertyName": "result"
}}
```
