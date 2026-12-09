---
title: "Appointment Cancellation Reasons"
slug: "appointment-cancellation-reasons"
updated: 2026-10-16T22:28:41Z
published: 2026-10-16T22:28:41Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/appointment-cancellation-reasons"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Appointment Cancellation Reasons

FR
    FieldRoutes

# Appointment Cancellation Reasons API Reference

Retrieve the configured reasons available when cancelling a service appointment.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Appointment Cancellation Reasons API provides **read-only** access to the list of reasons an office has configured for cancelling service appointments. Each reason is a simple lookup entry with a display name, visibility flag, and office association.

These reasons are referenced when an appointment is cancelled in FieldRoutes, allowing consistent categorisation and reporting of why appointments were not completed.

Common use-cases include:

- Populating a cancellation reason dropdown in an external scheduling or CRM tool.
- Syncing the available cancellation reasons with a data warehouse for reporting.
- Validating cancellation reason IDs before submitting an appointment cancellation via the Appointments API.

**Tip**
    Filter by `visible=1` to retrieve only the reasons that are currently active and shown to staff in the FieldRoutes application.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/appointmentCancellationReason/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/appointmentCancellationReason/search HTTP/1.1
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

The following fields are returned in full Appointment Cancellation Reasons records.

| Field | Type | Description |
| --- | --- | --- |
| `cancellationReasonID` | int | Unique primary key for this cancellation reason. |
| `officeID` | int | The FieldRoutes office that owns this reason. `-1` indicates a system-wide reason available to all offices. |
| `visible` | int | `1` = visible to staff, `0` = hidden. Used by the FieldRoutes application to hide/show reasons. |
| `systemReserved` | int | Legacy field. This field no longer exists in the schema and will always return `0`. |
| `reason` | string | Human-readable description of the appointment cancellation reason (e.g., "Customer Not Home", "Weather", "Technician Unavailable"). |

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
  "endpoint": "appointmentCancellationReason",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "appointmentCancellationReasonIDs": [101, 102],
  "propertyName": "appointmentCancellationReasonIDs"
}}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "appointmentCancellationReasonIDsNoDataExported": [],
  "appointmentCancellationReasons": [
    {
      "cancellationReasonID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "appointmentCancellationReasons"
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

### Example 1: List all visible cancellation reasons

```
## Request
POST /api/appointmentCancellationReason/search HTTP/1.1
Host: mycompany.fieldroutes.com
Content-Type: application/json
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY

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
  "endpoint": "appointmentCancellationReason",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "appointmentCancellationReasonIDs": [101, 102],
  "propertyName": "appointmentCancellationReasonIDs"
}}
```

### Example 2: Get a single cancellation reason

```
## Request
POST /api/appointmentCancellationReason/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "cancellationReasonID": "2"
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
  "endpoint": "appointmentCancellationReason",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "appointmentCancellationReasons": [
    {
      "cancellationReasonID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "appointmentCancellationReasons"
}}
```

### Example 3: Search cancellation reasons for a specific office

```
## Request
POST /api/appointmentCancellationReason/search HTTP/1.1
Host: mycompany.fieldroutes.com
Content-Type: application/json
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY

{
  "officeIDs": [3]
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
  "endpoint": "appointmentCancellationReason",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "appointmentCancellationReasonIDs": [101, 102],
  "propertyName": "appointmentCancellationReasonIDs"
}}
```
