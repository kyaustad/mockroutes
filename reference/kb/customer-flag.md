---
title: "Customer Flag"
slug: "customer-flag"
updated: 2026-10-16T22:28:59Z
published: 2026-10-16T22:28:59Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/customer-flag"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Customer Flag

FR
    FieldRoutes

# Customer Flag API Reference

Search, retrieve, and update customer flags including system flags and user-defined generic flags.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Customer Flag API provides access to customer-level flags in FieldRoutes. Flags are boolean or descriptive markers attached to customers that drive business logic, workflow automation, and reporting. The endpoint aggregates both **system flags** (built-in flags stored on the customer record and related tables) and **user-defined generic flags** (custom flags created per office).

Common use-cases include:

- Retrieving all active flags for a set of customers to display on dashboards or customer detail pages.
- Searching for customers that have a specific flag set (e.g., all customers with `pendingCancellation`).
- Setting or clearing system flags such as Paid In Full, Pending Cancel, or Prefers Paper on a customer.

**Tip**
    The search endpoint returns customer IDs, not individual flag IDs. Each customer may have multiple flags, all of which are returned in the `getData` response keyed by `customerID`.
  **Deleted Customers**
    Records returned by this endpoint are scoped to their parent customer. When a customer is deleted, FieldRoutes negates the customer's `officeID` (for example, office `5` becomes `-5`), so records belonging to deleted customers are excluded from normal office-scoped queries.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/customerFlag/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/customerFlag/search HTTP/1.1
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

Each flag record returned by `getData` contains the following fields. Multiple rows may be returned per customer (one per active flag).

| Field | Type | Description |
| --- | --- | --- |
| `customerID` | int | The customer this flag belongs to. Serves as the primary grouping key. |
| `flag` | string | Flag code identifier. System flags: `paidInFull`, `switchOver`, `purpleDragon`, `salesmanAPay`, `pendingCancellation`, `prefersPaper`, `collectionsStage`. User-defined generic flags use their custom `code` value. |
| `flagValue` | string | The value of the flag. Typically `"On"` or `"Off"` for boolean flags. For `collectionsStage`, contains the stage description text. |

### System Flag Reference

The following system flags are aggregated from multiple underlying tables:

| Flag Code | Source | Description |
| --- | --- | --- |
| `paidInFull` | `customers.paidInFull` | Customer has been marked as paid in full. |
| `switchOver` | `customers.termiteMonitoring` | Customer is flagged for switch-over (termite monitoring). |
| `purpleDragon` | `customers.purpleDragon` | Purple Dragon flag (special handling indicator). |
| `salesmanAPay` | `customers.salesmanAPay` | Sales representative A-Pay commission flag. |
| `pendingCancellation` | `customerFlags` (flagType=0) | Customer has a pending cancellation request. |
| `prefersPaper` | `customerFlags` (flagType=1) | Customer prefers paper communications. |
| `collectionsStage` | `stageUpdates` / `stages` | Current collections stage. The `flagValue` contains the stage description rather than "On"/"Off". |
| *(custom)* | `genericFlagAssignment` / `genericFlags` | User-defined generic flags. The `flag` value is the custom flag's `code`. |

## 7. Error Handling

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
  "requestAction": "update",
  "endpoint": "customerFlag",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the customerID of the affected record
  "propertyName": "result"
}}
```

Business-logic rejections (e.g. validation failures) may return HTTP `200` with `success: false` and a `message` or `error` field. Always check the `success` flag, not only the HTTP status.

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value. |
| `404` | Customer not found for the supplied identifier. |
| `200` + `success:false` | Business rule violation — see the `error` field for details. |
| `500` | Internal server error — contact FieldRoutes support. |

### Common Validation Errors

| Condition | Message |
| --- | --- |
| Customer does not belong to API office | "Customer {id} does not belong to office {officeID}." |
| Setting pendingCancel without reason ID | "Must include Pending Cancel Reason ID." |
| Missing required `customerID` | "customerID is required." |

## 8. Full Examples

### Example 1: Search for Customers with Pending Cancellation

```
## Request
POST /api/customerFlag/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerFlags[operator]": "IN",
  "customerFlags[value][0]": "pendingCancellation"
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
  "endpoint": "customerFlag",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "customerIDs": [101, 102],
  "propertyName": "customerIDs"
}}
```

### Example 2: Get Flags for Specific Customers with Flag Filter

```
## Request
POST /api/customerFlag/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerIDs[0]": 1001,
  "customerIDs[1]": 1002,
  "limitCustomerFlags[operator]": "IN",
  "limitCustomerFlags[value][0]": "paidInFull",
  "limitCustomerFlags[value][1]": "prefersPaper"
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
  "endpoint": "customerFlag",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "customerFlags": [
    {
      "customerID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "customerFlags"
}}
```

### Example 3: Set Pending Cancellation Flag

```
## Request
POST /api/customerFlag/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerID": 1001,
  "pendingCancel": 1,
  "pendingCancelReasonID": 5,
  "pendingCancelNotes": "Customer requested cancellation via phone"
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
  "requestAction": "update",
  "endpoint": "customerFlag",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the customerID of the affected record
  "propertyName": "result"
}}
```

### Example 4: Clear Pending Cancel and Set Paid In Full

```
## Request
POST /api/customerFlag/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerID": 1001,
  "pendingCancel": 0,
  "paidInFull": 1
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
  "requestAction": "update",
  "endpoint": "customerFlag",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the customerID of the affected record
  "propertyName": "result"
}}
```

### Example 5: Set Multiple Flags at Once

```
## Request
POST /api/customerFlag/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerID": 1002,
  "paidInFull": 1,
  "prefersPaper": 1,
  "purpleDragon": 0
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
  "requestAction": "update",
  "endpoint": "customerFlag",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the customerID of the affected record
  "propertyName": "result"
}}
```

### Example 6: Error — Missing Pending Cancel Reason

```
## Request
POST /api/customerFlag/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerID": 1001,
  "pendingCancel": 1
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
  "requestAction": "update",
  "endpoint": "customerFlag",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the customerID of the affected record
  "propertyName": "result"
}}
```
