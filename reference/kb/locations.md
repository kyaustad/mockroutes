---
title: "Locations"
slug: "locations"
updated: 2026-10-16T22:29:23Z
published: 2026-10-16T22:29:23Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/locations"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Locations

FR
    FieldRoutes

# Locations API Reference

Retrieve office location records used for scheduling, routing, and organizational grouping.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The **Locations** endpoint provides read-only access to location records within the FieldRoutes system. Locations represent physical service areas or organizational groupings that belong to an office and are used for scheduling, routing, and reporting.

Common use-cases include:

- Listing all visible locations for an office to populate dropdowns in external applications.
- Syncing location data with external mapping or territory management tools.
- Filtering locations by visibility status to show only active service areas.

**Tip**
    This is a read-only endpoint. Only `search` and `getData` methods are available. Locations with `officeID = -1` are global and available across all offices. The `system` field indicates whether the location is a system-managed default.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/location/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/location/search HTTP/1.1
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

The following fields are returned in full Location records.

| Field | Type | Description |
| --- | --- | --- |
| `locationID` | int | Unique primary key for the location record. |
| `officeID` | int | The FieldRoutes office that owns this location. `-1` indicates a global location available to all offices. |
| `name` | string | Display name of the location. |
| `visible` | int | Visibility flag. `1` = visible to staff in the application, `0` = hidden. |
| `system` | int | System flag. `1` = system-managed default location, `0` = user-created location. |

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
  "endpoint": "location",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "locationIDs": [101, 102],
  "propertyName": "locationIDs"
}}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "locationIDsNoDataExported": [],
  "locations": [
    {
      "locationID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "locations"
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

### Example 1: Search all visible locations for an office

```
## Request
POST /api/location/search HTTP/1.1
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
  "endpoint": "location",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "locationIDs": [101, 102],
  "propertyName": "locationIDs"
}}
```

### Example 2: Get a single location by ID

```
## Request
POST /api/location/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "locationID": 10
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
  "endpoint": "location",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "locations": [
    {
      "locationID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "locations"
}}
```

### Example 3: Search for IDs only (no data)

```
## Request
POST /api/location/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "officeIDs": 1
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
  "endpoint": "location",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "locationIDs": [101, 102],
  "propertyName": "locationIDs"
}}
```
