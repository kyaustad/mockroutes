---
title: "Reservice Reasons"
slug: "reservice-reasons"
updated: 2026-10-16T22:29:33Z
published: 2026-10-16T22:29:33Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/reservice-reasons"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Reservice Reasons

FR
    FieldRoutes

# Reservice Reasons API Reference

Retrieve reservice (reschedule) reason records used to categorize why an appointment requires a follow-up service visit.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The **Reservice Reasons** endpoint provides read-only access to reservice reason records. These records define the available reasons that can be assigned when an appointment is rescheduled or a follow-up service visit is needed. Each reason belongs to a specific office and can be shown or hidden from staff through the visibility flag.

Common use-cases include:

- Populating a dropdown of reservice reasons in a custom scheduling or dispatching application.
- Syncing available reservice reasons with external workflow tools for appointment management.
- Reporting on the frequency of specific reservice reasons to identify service quality trends.

**Tip**
    This is a read-only endpoint. Only `search` and `getData` methods are available. Reservice reasons are managed in **Admin > Preferences > Reservice Reasons**. Reasons with `officeID = -1` are global and available across all offices. Use the `visible` filter to retrieve only reasons currently shown to staff.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/reserviceReason/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/reserviceReason/search HTTP/1.1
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

The following fields are returned in full Reservice Reason records.

| Field | Type | Description |
| --- | --- | --- |
| `reserviceReasonID` | int | Unique primary key for the reservice reason record. |
| `officeID` | int | The FieldRoutes office that owns this reason. `-1` indicates a global reason available to all offices. |
| `visible` | int | Visibility flag used by the FieldRoutes application to hide or show the reason from staff. `1` = visible, `0` = hidden. |
| `reason` | string | Description of the appointment reschedule / reservice reason. |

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
  "endpoint": "reserviceReason",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "reserviceReasonIDs": [101, 102],
  "propertyName": "reserviceReasonIDs"
}}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "reserviceReasonIDsNoDataExported": [],
  "reserviceReasons": [
    {
      "reserviceReasonID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "reserviceReasons"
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

### Example 1: Search all visible reservice reasons for an office

```
## Request
POST /api/reserviceReason/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "officeIDs": 1,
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
  "endpoint": "reserviceReason",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "reserviceReasonIDs": [101, 102],
  "propertyName": "reserviceReasonIDs"
}}
```

### Example 2: Get a single reservice reason by ID

```
## Request
POST /api/reserviceReason/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "reserviceReasonID": 1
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
  "endpoint": "reserviceReason",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "reserviceReasons": [
    {
      "reserviceReasonID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "reserviceReasons"
}}
```

### Example 3: Search for IDs only across multiple offices

```
## Request
POST /api/reserviceReason/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "officeIDs": [1, 2, 3]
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
  "endpoint": "reserviceReason",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "reserviceReasonIDs": [101, 102],
  "propertyName": "reserviceReasonIDs"
}}
```
