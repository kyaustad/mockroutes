---
title: "Payments"
slug: "payments"
updated: 2026-10-16T22:29:30Z
published: 2026-10-16T22:29:30Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/payments"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Payments

FR
    FieldRoutes

# Payments API Reference

Search, retrieve, create, refund, and write off customer payments.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Payments API provides programmatic access to customer payment records in FieldRoutes. It supports the full lifecycle of a payment — from collecting cash, check, credit card, and ACH payments through to issuing refunds and recording balance write-offs.

Common use-cases include:

- Processing credit card or ACH payments on behalf of a customer from an external portal or integration.
- Recording offline payments (cash, check, coupon) that were collected outside of FieldRoutes.
- Issuing full or partial refunds against previously successful payments.
- Writing off uncollectable balances using coupon-type payments.
- Searching and exporting payment history for reporting or reconciliation with external accounting systems.

**Tip**
    Use the `includeData=1` parameter on the search endpoint to retrieve full payment records in a single request, avoiding the need for a follow-up `getData` call. Results are limited to 1,000 rows when `includeData` is enabled.
  **Rate Limiting**
    The `create`, `createRefund`, and `createWriteoff` endpoints have a bulk rate limit of **1 request per call**. These endpoints do not support batch/bulk operations.
  **Deleted Customers and Negative `officeID`**
    When a customer is deleted, FieldRoutes soft-deletes the customer and its related records by negating their `officeID` (for example, office `5` becomes `-5`). A negative `officeID` therefore indicates the record belongs to a deleted customer; such records are excluded from normal office-scoped queries.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/payment/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/payment/search HTTP/1.1
Host: mycompany.fieldroutes.com
Content-Type: application/json

{
  "authenticationToken": "YOUR_AUTH_TOKEN",
  "authenticationKey": "YOUR_AUTH_KEY",
  ...
}
```

**Security Note**
    Never expose your API credentials in client-side code or public repositories. Rotate keys immediately if they are compromised.
  

## 3. Data Model

The following fields are returned in full Payment records retrieved via the `getData` or `search` (with `includeData=1`) endpoints.

| Field | Type | Description |
| --- | --- | --- |
| `paymentID` | int | Unique primary key identifying this payment record. |
| `officeID` | int | The FieldRoutes office that owns and processed this payment. A negative value (e.g. `-5`) indicates the record belongs to a deleted customer. |
| `customerID` | int | The customer account this payment is associated with. |
| `date` | datetime | The date and time the payment was recorded (`YYYY-MM-DD HH:MM:SS`). |
| `paymentMethod` | int | The method used for payment. Values: `0` = Coupon, `1` = Cash, `2` = Check, `3` = Credit Card, `4` = ACH, `5` = Credit Memo. |
| `amount` | double | The total monetary amount of the payment in the office's currency. |
| `appliedAmount` | double | The portion of the payment that has been applied toward outstanding invoices or balances. |
| `unassignedAmount` | double | The portion of the payment that remains unapplied and is available as a credit on the customer's account. |
| `status` | int | The outcome of the payment transaction. `0` = Unsuccessful (declined or failed), `1` = Successful, `2` = Void, `3` = In Dispute, `4` = Disputed - Won, `5` = Disputed - Lost, `6` = Disputed - Closed, `7` = ACH Return. **Note:** Refunds do NOT change this field — both the original payment and its reversal record remain at `status = 1`. To identify refunded payments, query for records where `originalPaymentID` equals the payment in question. |
| `invoiceIDs` | string | Comma-separated list of ticket (invoice) IDs this payment was applied to. Empty string if not yet applied. |
| `paymentApplications` | array | Detailed breakdown of how the payment was applied. Each entry contains `ticketID`, `dateApplied`, `appliedAmount`, and `taxCollected`. |
| `employeeID` | int | The employee who recorded or processed the payment. `0` if recorded by the system or API without a specific employee. |
| `officePayment` | int | Flag indicating if this is an office-level payment (`1`) or a standard customer payment (`0`). |
| `collectionPayment` | int | Flag indicating if this payment was collected through the collections (ARM) process. `1` = yes, `0` = no. |
| `writeOff` | int | Flag indicating if this payment is a balance write-off. `1` = write-off, `0` = normal payment. |
| `creditMemo` | int | Flag indicating if this payment is a credit memo. `1` = credit memo, `0` = normal payment. |
| `paymentOrigin` | int | Where the payment originated from. `0` = Office Software, `1` = Customer Portal, `2` = Sales App, `3` = Technician App, `4` = ARM (collections). |
| `originalPaymentID` | int | For refund/reversal records, this references the `paymentID` of the original payment that was refunded. `0` or `null` for original (non-refund) payments. When this field is populated, the record represents a refund or reversal, and the `amount` will be negative. This mechanism applies to all payment methods including coupons. |
| `lastFour` | string | The last four digits of the credit card or bank account used, if applicable. Useful for display and reconciliation. |
| `notes` | string | Notes from the payment processor or gateway (e.g., approval codes, decline reasons). |
| `customerNotes` | string | Customer-facing notes or descriptions associated with the payment. |
| `batchOpened` | datetime | The date and time the payment batch containing this payment was opened. |
| `batchClosed` | datetime | The date and time the payment batch was closed/settled. Null if the batch is still open. |
| `paymentSource` | string | Describes how the payment was initiated. Possible values: `API`, `Batch Process`, `Collections`, `Customer Portal`, `Manual`, `Trigger`, `Import`. |
| `dateUpdated` | datetime | Timestamp of the last modification to this payment record. |
| `transactionID` | int | The payment gateway transaction identifier, used for reconciliation with the payment processor. |
| `subscriptionID` | int | The subscription this payment is restricted to. When set, the payment is only applied to invoices belonging to this subscription. `0` if not limited. |
| `cardType` | string | The card brand used for the payment (e.g., `Visa`, `Mastercard`, `Amex`, `Discover`). Empty for non-card payments. |

### Payment Applications Sub-Object

Each entry in the `paymentApplications` array describes how a portion of the payment was applied to a specific invoice:

| Field | Type | Description |
| --- | --- | --- |
| `ticketID` | int | The invoice/ticket this portion was applied to. |
| `dateApplied` | datetime | When this application was recorded. |
| `appliedAmount` | double | The dollar amount applied to this invoice. |
| `taxCollected` | double | The tax portion collected as part of this application. |

## 9. Error Handling

All error responses share a consistent envelope:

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

Business-logic rejections (e.g. validation failures in the create flow) are thrown as exceptions and returned with `success: false`. Always check the `success` flag, not only the HTTP status.

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access the payments endpoint. |
| `400` | A required parameter is missing or has an invalid value. |
| `404` | Payment, customer, subscription, or ticket not found for the supplied identifier. |
| `500` | Internal server error — contact FieldRoutes support. |

### Common Validation Errors

| Condition | Error Message |
| --- | --- |
| Both `ticketID` and `subscriptionID` provided | "Cannot simultaneously assign a payment to both a ticket and subscription." |
| Charging a non-card/ACH method | "Cannot charge payment method {n}." |
| Subscription not found | "Could not find the specified subscriptionID." |
| Subscription belongs to different office | "subscriptionID does not belong to this office." |
| Subscription/customer mismatch | "billToAccountID ({id}) for subscriptionID ({id}) does not match sent customerID ({id})" |
| Ticket not found | "Could not find the specified ticketID." |
| Ticket belongs to different office | "ticketID does not belong to this office." |
| Payment profile ownership mismatch | "Specified payment profile does not match the customerID given" |
| Payment processing failed | "Payment failed: {gateway message}" |
| Refund payment not in office | "paymentID does not belong to this office." |
| Refund declined by gateway | Gateway-specific error message (e.g., "Transaction not found or already refunded.") |
| Write-off customer not in office | "customerID does not belong to this office." |

## 10. Full Examples

### Example 1: Search for Successful Payments by Customer

```
## Request
POST /api/payment/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerIDs": 1200,
  "status": 1
}

## Response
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
}}
```

### Example 2: Get Full Payment Details

```
## Request
POST /api/payment/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "paymentIDs": [5001, 5002]
}
```

### Example 3: Process a Credit Card Payment

```
## Request
POST /api/payment/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "doCharge": 1,
  "paymentMethod": 3,
  "customerID": 1200,
  "amount": 99.50,
  "paymentProfileID": 450,
  "notes": "Quarterly service payment"
}

## Response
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
  "payments": [
    {
      "paymentID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "payments"
}}
```

### Example 4: Record an Offline Cash Payment

```
## Request
POST /api/payment/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "doCharge": 0,
  "paymentMethod": 1,
  "customerID": 1200,
  "amount": 50.00,
  "employeeID": 45,
  "ticketID": 8005,
  "notes": "Cash collected at door"
}

## Response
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

### Example 5: Issue a Partial Refund

```
## Request
POST /api/payment/createRefund HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "paymentID": 5001,
  "amount": 50.00,
  "notes": "Partial refund for missed service"
}

## Response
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

### Example 6: Record a Refund Without Gateway Processing

```
## Request
POST /api/payment/createRefund HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "paymentID": 5002,
  "skipProcessing": 1,
  "notes": "Refunded externally via bank"
}

## Response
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

### Example 7: Write Off a Customer Balance

```
## Request
POST /api/payment/createWriteoff HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerID": 1200,
  "amount": 25.00,
  "couponNumber": "WO-2026-0042",
  "couponDescription": "Manager approved balance forgiveness",
  "notes": "Customer dispute resolved"
}

## Response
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
