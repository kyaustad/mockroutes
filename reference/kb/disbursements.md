---
title: "Disbursements"
slug: "disbursements"
updated: 2026-10-16T22:29:06Z
published: 2026-10-16T22:29:06Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/disbursements"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Disbursements

FR
    FieldRoutes

# Disbursements API Reference

Retrieve payment gateway disbursement (payout) records for financial reconciliation.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Disbursements API provides **read-only** access to payment gateway disbursement records. A disbursement represents a batch payout from the payment processor to your bank account, containing the aggregated net amount of processed transactions for a given period.

Common use-cases include:

- Reconciling bank deposits against gateway disbursement records.
- Building financial reports that track payout amounts and timing.
- Feeding disbursement data into accounting or ERP systems for automated reconciliation.

**Tip**
    Use the Disbursement Items API to drill down into the individual transactions that make up each disbursement.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/disbursement/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/disbursement/search HTTP/1.1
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

The following fields are returned in full Disbursement records.

| Field | Type | Description |
| --- | --- | --- |
| `gatewayDisbursementID` | int | Unique primary key of the disbursement record. |
| `dateCreated` | date | Date the disbursement record was created. |
| `dateUpdated` | date | Date the disbursement record was last updated. |
| `amount` | number | The total net amount of the disbursement (payout to your bank account). |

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
  "endpoint": "disbursement",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "disbursementIDs": [101, 102],
  "propertyName": "disbursementIDs"
}}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "disbursementIDsNoDataExported": [],
  "disbursements": [
    {
      "gatewayDisbursementID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "disbursements"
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

### Example 1: Search all disbursements with data

```
## Request
POST /api/disbursement/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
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
  "endpoint": "disbursement",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "disbursementIDs": [101, 102],
  "propertyName": "disbursementIDs"
}}
```

### Example 2: Search disbursements by date range

```
## Request
POST /api/disbursement/search HTTP/1.1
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
  "endpoint": "disbursement",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "disbursementIDs": [101, 102],
  "propertyName": "disbursementIDs"
}}
```

### Example 3: Get specific disbursement records

```
## Request
POST /api/disbursement/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "gatewayDisbursementIDs": [501, 502]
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
  "endpoint": "disbursement",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "disbursements": [
    {
      "gatewayDisbursementID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "disbursements"
}}
```
