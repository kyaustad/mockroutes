---
title: "Application Methods"
slug: "application-methods"
updated: 2026-10-16T22:28:39Z
published: 2026-10-16T22:28:39Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/application-methods"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Application Methods

FR
    FieldRoutes

# Application Methods API Reference

Retrieve application methods used for pest control chemical and product applications.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Application Methods API provides **read-only** access to the list of application methods configured for an office. Application methods describe how chemicals, pesticides, and products are applied during service appointments (e.g., "Spray", "Bait Station", "Granular", "Crack & Crevice").

Common use-cases include:

- Populating a dropdown of application methods when building a service ticket in an external system.
- Synchronising the list of available methods with a reporting or compliance tool.
- Filtering visible vs. hidden application methods for technician mobile interfaces.

**Tip**
    Application methods with `systemReserved = 1` are built-in defaults and cannot be modified or deleted within FieldRoutes.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/applicationMethod/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/applicationMethod/search HTTP/1.1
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

The following fields are returned in full Application Methods records.

| Field | Type | Description |
| --- | --- | --- |
| `applicationMethodID` | int | Unique primary key (aliased from `methodID`). |
| `officeID` | int | The FieldRoutes office that owns this method. `-1` indicates a system-wide method available to all offices. |
| `applicationMethod` | string | Display name of the application method (e.g., "Spray", "Bait Station"). |
| `visible` | int | `1` = visible to staff, `0` = hidden. |
| `systemReserved` | int | `1` = built-in system method, `0` = user-created. |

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
  "endpoint": "applicationMethod",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "applicationMethodIDs": [101, 102],
  "propertyName": "applicationMethodIDs"
}}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "applicationMethodIDsNoDataExported": [],
  "applicationMethods": [
    {
      "applciationMethodID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "applicationMethods"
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

### Example 1: List all visible application methods

```
## Request
POST /api/applicationMethod/search HTTP/1.1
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
  "endpoint": "applicationMethod",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "applicationMethodIDs": [101, 102],
  "propertyName": "applicationMethodIDs"
}}
```

### Example 2: Get a single application method

```
## Request
POST /api/applicationMethod/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "applicationMethodID": "2"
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
  "endpoint": "applicationMethod",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "applicationMethods": [
    {
      "applciationMethodID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "applicationMethods"
}}
```

### Example 3: Search by specific office

```
## Request
POST /api/applicationMethod/search HTTP/1.1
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
  "endpoint": "applicationMethod",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "applicationMethodIDs": [101, 102],
  "propertyName": "applicationMethodIDs"
}}
```
