---
title: "Cancellation Reasons"
slug: "cancellation-reasons"
updated: 2026-10-16T22:28:47Z
published: 2026-10-16T22:28:47Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/cancellation-reasons"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Cancellation Reasons

FR
    FieldRoutes

# Cancellation Reasons API Reference

Search and retrieve cancellation reasons used when cancelling customer subscriptions.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Cancellation Reasons API provides read-only access to the cancellation reasons configured for an office. Cancellation reasons are used throughout the FieldRoutes application when cancelling customer subscriptions, allowing staff to categorize why a customer is leaving. Each reason is office-specific and can be toggled visible or hidden to control which options staff members see during the cancellation workflow.

Common use-cases include:

- Populating a dropdown of cancellation reasons in a custom cancellation workflow or CRM integration.
- Syncing cancellation reason codes to an external analytics or reporting system.
- Auditing which cancellation reasons are configured and visible for a given office.

**Read-Only Endpoint**
    The Cancellation Reasons API only supports `search` and `get` operations. Cancellation reasons are managed in **Admin > Preferences > Cancellation Reasons** and cannot be created, updated, or deleted via the API.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/cancellationReason/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/cancellationReason/search HTTP/1.1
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

The following fields are returned in full Cancellation Reason records. The underlying database table is `cancellationReasons`, aliased as `ca` in queries.

| Field | Type | Description |
| --- | --- | --- |
| `reasonID` | int | Unique primary key identifying the cancellation reason. |
| `officeID` | int | The FieldRoutes office that owns this cancellation reason. A value of `-1` indicates a global reason available to all offices. |
| `visible` | int | Controls whether this reason is shown to staff in the cancellation workflow. `1` = visible, `0` = hidden. Used by the FieldRoutes application to hide/show reasons from staff. |
| `systemReserved` | int | Legacy field that previously indicated system-reserved reasons with fixed actions. This field no longer exists in the database schema and will always return `0`. |
| `reason` | string | Human-readable description of the cancellation reason (e.g. "Moving out of service area", "Price too high", "Service quality"). |

**Office Scoping**
    When retrieving data, results are automatically scoped to the authenticated user's office plus any global reasons (officeID = `-1`). This ensures that each office only sees its own cancellation reasons and shared global ones.
  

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
  "endpoint": "cancellationReason",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the reasonID of the affected record
  "propertyName": "result"
}}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value (e.g. non-numeric ID). |
| `404` | No cancellation reason found for the supplied identifier, or the reason belongs to a different office. |
| `500` | Internal server error — contact FieldRoutes support. |

### Business Rules

| Rule | Behavior |
| --- | --- |
| Office scoping | Results are automatically filtered to the authenticated user's office plus global reasons (`officeID = -1`). Passing an `officeID` that your API key does not have access to will return an empty result set rather than an error. |
| Read-only | This endpoint does not support `create`, `update`, or `delete` operations. Attempting to call those actions will return a `403` or method-not-found error. |
| Legacy `systemReserved` field | This field is no longer backed by a database column and always returns `0`. Do not rely on this field for business logic. |

## 7. Full Examples

### Example 1: List All Visible Cancellation Reasons

```
## Request
POST /api/cancellationReason/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "visible": 1,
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
  "endpoint": "cancellationReason",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "cancellationReasonIDs": [101, 102],
  "propertyName": "cancellationReasonIDs"
}}
```

### Example 2: Search for IDs Only (No Data)

```
## Request
POST /api/cancellationReason/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "officeIDs": 3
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
  "endpoint": "cancellationReason",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "cancellationReasonIDs": [101, 102],
  "propertyName": "cancellationReasonIDs"
}}
```

### Example 3: Get a Specific Cancellation Reason by ID

```
## Request
POST /api/cancellationReason/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "reasonIDs": 5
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
  "endpoint": "cancellationReason",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "cancellationReasons": [
    {
      "reasonID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "cancellationReasons"
}}
```

### Example 4: Filter by Multiple Reason IDs with Operator Syntax

```
## Request
POST /api/cancellationReason/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "reasonIDs[operator]": "IN",
  "includeData": 1,
  "reasonIDs[value]": [1, 2, 5]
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
  "endpoint": "cancellationReason",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "cancellationReasonIDs": [101, 102],
  "propertyName": "cancellationReasonIDs"
}}
```

### Example 5: Header Authentication with cURL

```
# Search for all visible cancellation reasons using cURL
curl -X POST https://mycompany.fieldroutes.com/api/cancellationReason/search \
  -H "authenticationToken: abc123" \
  -H "authenticationKey: xyz789" \
  -H "Content-Type: application/json" \
  -d "visible=1&includeData=1"
```
