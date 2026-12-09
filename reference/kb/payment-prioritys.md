---
title: "Payment Prioritys"
slug: "payment-prioritys"
updated: 2026-10-16T22:29:27Z
published: 2026-10-16T22:29:27Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/payment-prioritys"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Payment Prioritys

FR
    FieldRoutes

# Payment Prioritys API Reference

Retrieve payment priority records that control how payments are allocated across tickets, subscriptions, customers, and billing cycles.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The **Payment Prioritys** endpoint provides read-only access to payment priority records. Payment priorities define the allocation rules for how a payment is distributed across invoices, subscriptions, or customers. Each priority record is linked to a specific payment and specifies its scope through the `limitType` field.

Common use-cases include:

- Retrieving payment allocation details for a specific payment to understand how funds were distributed.
- Auditing payment priority assignments for reconciliation with external accounting systems.
- Building reports on payment distribution patterns across tickets, subscriptions, and customers.

**Tip**
    This is a read-only endpoint. Only `search` and `getData` methods are available. The `limitType` field uses short codes: `TI` = ticket, `SU` = subscription, `CU` = customer, `CY` = billing cycle.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/paymentPriority/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/paymentPriority/search HTTP/1.1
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

The following fields are returned in full Payment Priority records.

| Field | Type | Description |
| --- | --- | --- |
| `paymentPriorityID` | int | Unique primary key for the payment priority record. |
| `paymentID` | int | The payment this priority belongs to. |
| `limitType` | string | Scope of the payment priority allocation. Values: `TI` = ticket, `SU` = subscription, `CU` = customer, `CY` = billing cycle. |
| `ticketID` | int | Ticket ID tied to this payment priority (when `limitType = TI`). |
| `subscriptionID` | int | Subscription ID tied to this payment priority (when `limitType = SU`). |
| `referenceID` | int | General reference ID for the payment priority record. |
| `transactionID` | string | External transaction ID associated with this payment priority. |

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
  "endpoint": "paymentPriority",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "paymentPriorityIDs": [101, 102],
  "propertyName": "paymentPriorityIDs"
}}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "paymentPriorityIDsNoDataExported": [],
  "paymentPrioritys": [
    {
      "paymentPriorityID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "paymentPrioritys"
}}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value. |
| `404` | Record not found for the supplied identifier. |
| `500` | Internal server error — contact FieldRoutes support. |

## 7. Full Examples

### Example 1: Search payment priorities by payment ID with full data

```
## Request
POST /api/paymentPriority/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "paymentID": 5678,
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
  "endpoint": "paymentPriority",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "paymentPriorityIDs": [101, 102],
  "propertyName": "paymentPriorityIDs"
}}
```

### Example 2: Get a single payment priority by ID

```
## Request
POST /api/paymentPriority/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "paymentPriorityID": 301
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
  "endpoint": "paymentPriority",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "paymentPrioritys": [
    {
      "paymentPriorityID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "paymentPrioritys"
}}
```

### Example 3: Search by limit type (ticket-scoped priorities)

```
## Request
POST /api/paymentPriority/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "limitType": "TI"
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
  "endpoint": "paymentPriority",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "paymentPriorityIDs": [101, 102],
  "propertyName": "paymentPriorityIDs"
}}
```
