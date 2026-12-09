---
title: "Chargebacks"
slug: "chargebacks"
updated: 2026-10-16T22:28:49Z
published: 2026-10-16T22:28:49Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/chargebacks"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Chargebacks

FR
    FieldRoutes

# Chargebacks API Reference

Retrieve payment chargeback records from the gateway for reconciliation and dispute tracking.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Chargebacks API provides **read-only** access to payment chargeback records stored in the FieldRoutes gateway. A chargeback occurs when a customer disputes a payment with their card issuer, resulting in a reversal of funds.

Common use-cases include:

- Monitoring and reconciling chargebacks against your payment records.
- Feeding chargeback data into accounting or dispute-management systems.
- Generating reports on chargeback trends by office, reason code, or date range.

**Tip**
    Pair chargeback records with the Payments API to get full context on the original transaction that was disputed.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/chargeback/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/chargeback/search HTTP/1.1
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

The following fields are returned in full Chargeback records.

| Field | Type | Description |
| --- | --- | --- |
| `gatewayChargebackID` | int | Unique primary key of the chargeback record. |
| `officeID` | int | The FieldRoutes office that owns this chargeback. This is the owning office; it is not used as a deleted-customer or global marker. |
| `dateCreated` | date | Date the chargeback record was created. |
| `dateUpdated` | date | Date the chargeback record was last updated. |
| `chargebackAmount` | decimal | The monetary amount of the chargeback. |
| `chargebackReasonCode` | string | The reason code provided by the card network for the chargeback (e.g., fraud, duplicate, etc.). |
| `paymentID` | int | The ID of the original payment that was charged back. Use with the Payments API for full details. |
| `gatewayBillingName` | int | Gateway billing name identifier associated with the chargeback. |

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
  "endpoint": "chargeback",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "chargebackIDs": [101, 102],
  "propertyName": "chargebackIDs"
}}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "chargebackIDsNoDataExported": [],
  "chargebacks": [
    {
      "gatewayChargebackID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "chargebacks"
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

### Example 1: Search chargebacks by office

```
## Request
POST /api/chargeback/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "includeData": 1,
  "officeIDs": [1]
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
  "endpoint": "chargeback",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "chargebackIDs": [101, 102],
  "propertyName": "chargebackIDs"
}}
```

### Example 2: Search chargebacks by date range

```
## Request
POST /api/chargeback/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "dateCreated[operator]": "BETWEEN",
  "dateCreated[value]": ["2025-01-01", "2025-03-31"]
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
  "endpoint": "chargeback",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "chargebackIDs": [101, 102],
  "propertyName": "chargebackIDs"
}}
```

### Example 3: Get specific chargeback records

```
## Request
POST /api/chargeback/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "gatewayChargebackIDs": [301, 302]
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
  "endpoint": "chargeback",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "chargebacks": [
    {
      "gatewayChargebackID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "chargebacks"
}}
```
