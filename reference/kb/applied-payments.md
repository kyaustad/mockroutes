---
title: "Applied Payments"
slug: "applied-payments"
updated: 2026-10-16T22:28:40Z
published: 2026-10-16T22:28:40Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/applied-payments"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Applied Payments

FR
    FieldRoutes

# Applied Payments API Reference

Retrieve records of payments applied to invoices/tickets for customer accounts.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Applied Payments API provides **read-only** access to the junction records that link a payment to the specific invoice (ticket) it was applied against. Each applied payment record represents a portion (or the full amount) of a payment allocated to a particular ticket, along with the tax collected on that application.

A single payment may be split across multiple tickets, resulting in multiple applied payment records. These records are effectively **immutable** -- once created, the `dateUpdated` should match `dateApplied`.

Common use-cases include:

- Reconciling payments against invoices in an external accounting or ERP system.
- Building a payment-to-invoice mapping for financial reporting and auditing.
- Tracking tax collection amounts per invoice for compliance purposes.

**Tip**
    Use the `paymentID` filter to find all invoices a specific payment was applied to, or use `ticketID` to find all payments applied to a specific invoice.
  **Deleted Customers and Negative `officeID`**
    When a customer is deleted, FieldRoutes soft-deletes the customer and its related records by negating their `officeID` (for example, office `5` becomes `-5`). A negative `officeID` therefore indicates the record belongs to a deleted customer; such records are excluded from normal office-scoped queries.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/appliedPayment/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/appliedPayment/search HTTP/1.1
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

The following fields are returned in full Applied Payments records.

| Field | Type | Description |
| --- | --- | --- |
| `appliedPaymentID` | int | Unique primary key for this applied payment record. |
| `officeID` | int | The FieldRoutes office that owns this record. A negative value (e.g. `-5`) indicates the record belongs to a deleted customer. |
| `paymentID` | int | Foreign key to the parent payment record. |
| `ticketID` | int | Foreign key to the invoice (ticket) this payment was applied to. |
| `customerID` | int | Foreign key to the customer who owns this transaction. |
| `dateApplied` | date | The date this payment was applied to the ticket. |
| `appliedBy` | int | Employee ID of the user who applied this payment. |
| `appliedAmount` | double | The monetary amount of the payment allocated to this ticket. |
| `taxCollected` | double | The amount of tax collected as part of this applied payment. |
| `dateUpdated` | date | Timestamp of the last update. Typically matches `dateApplied` as these records are immutable. |

## 6. Error Handling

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
  "requestAction": "get",
  "endpoint": "appliedPayment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "appliedPaymentIDs": [101, 102],
  "propertyName": "appliedPaymentIDs"
}}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "appliedPaymentIDsNoDataExported": [],
  "appliedPayments": [
    {
      "appliedPaymentID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "appliedPayments"
}}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value. |
| `404` | Record not found for the supplied identifier. |
| `500` | Internal server error -- contact FieldRoutes support. |

## 7. Full Examples

### Example 1: Find all applied payments for a specific ticket

```
## Request
POST /api/appliedPayment/search HTTP/1.1
Host: mycompany.fieldroutes.com
Content-Type: application/json
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY

{
  "ticketID": 2045,
  "includeData": 1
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
  "endpoint": "appliedPayment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "appliedPaymentIDs": [101, 102],
  "propertyName": "appliedPaymentIDs"
}}
```

### Example 2: Get a single applied payment

```
## Request
POST /api/appliedPayment/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "appliedPaymentID": "5001"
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
  "requestAction": "get",
  "endpoint": "appliedPayment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "appliedPayments": [
    {
      "appliedPaymentID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "appliedPayments"
}}
```

### Example 3: Search applied payments by customer and date range

```
## Request
POST /api/appliedPayment/search HTTP/1.1
Host: mycompany.fieldroutes.com
Content-Type: application/json
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY

{
  "customerID": 500,
  "dateApplied": "2025-01-01,2025-12-31"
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
  "endpoint": "appliedPayment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "appliedPaymentIDs": [101, 102],
  "propertyName": "appliedPaymentIDs"
}}
```
