---
title: "Disbursement Items"
slug: "disbursement-items"
updated: 2026-10-16T22:29:05Z
published: 2026-10-16T22:29:05Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/disbursement-items"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Disbursement Items

FR
    FieldRoutes

# Disbursement Items API Reference

Retrieve individual line items within a gateway disbursement for detailed transaction-level reconciliation.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Disbursement Items API provides **read-only** access to individual entries within a gateway disbursement. Each disbursement item represents a single transaction or fee that contributed to the overall disbursement amount, including payment settlements, refunds, and processing fees.

Common use-cases include:

- Drilling down from a disbursement to see every individual transaction it contains.
- Identifying processing fees and their types for cost analysis.
- Matching individual gateway events to internal payment records for full reconciliation.

**Tip**
    Use the `gatewayDisbursementID` filter to retrieve all items belonging to a specific disbursement. Combine with the Disbursements API for a complete payout picture.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/disbursementItem/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/disbursementItem/search HTTP/1.1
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

The following fields are returned in full Disbursement Item records. Each item includes gateway event metadata joined from the event types table.

| Field | Type | Description |
| --- | --- | --- |
| `gatewayDisbursementEntryID` | int | Unique primary key of the disbursement item. |
| `gatewayDisbursementID` | int | Foreign key linking this item to its parent disbursement record. |
| `dateCreated` | date | Date the disbursement item was created. |
| `dateUpdated` | date | Date the disbursement item was last updated. |
| `billingFirstName` | string | First name on the billing account for this transaction. |
| `billingLastName` | string | Last name on the billing account for this transaction. |
| `amount` | number | The original transaction amount. |
| `actualAmount` | number | The actual settled amount after adjustments (e.g., fees deducted). |
| `description` | string | Description of the disbursement entry. |
| `isFee` | int | Whether this item is a processing fee. `1` = fee, `0` = transaction. |
| `gatewayEventID` | int | The gateway event identifier associated with this entry. |
| `gatewayEventType` | string | Type of gateway event (e.g., sale, refund, chargeback). |
| `gatewayEventFeeType` | string | Fee classification type for the event, if applicable. |
| `gatewayEventDescription` | string | Human-readable description of the gateway event type. |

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
  "endpoint": "disbursementItem",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "disbursementItemIDs": [101, 102],
  "propertyName": "disbursementItemIDs"
}}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "disbursementItemIDsNoDataExported": [],
  "disbursementItems": [
    {
      "gatewayDisbursementEntryID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "disbursementItems"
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

### Example 1: Search items by parent disbursement

```
## Request
POST /api/disbursementItem/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "gatewayDisbursementID": 501,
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
  "endpoint": "disbursementItem",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "disbursementItemIDs": [101, 102],
  "propertyName": "disbursementItemIDs"
}}
```

### Example 2: Search disbursement items by date range

```
## Request
POST /api/disbursementItem/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "dateCreated[operator]": "BETWEEN",
  "dateCreated[value]": ["2025-03-01", "2025-03-31"]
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
  "endpoint": "disbursementItem",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "disbursementItemIDs": [101, 102],
  "propertyName": "disbursementItemIDs"
}}
```

### Example 3: Get specific disbursement item records

```
## Request
POST /api/disbursementItem/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "gatewayDisbursementEntryIDs": [7001, 7002]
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
  "endpoint": "disbursementItem",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "disbursementItems": [
    {
      "gatewayDisbursementEntryID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "disbursementItems"
}}
```
