---
title: "Doors"
slug: "doors"
updated: 2026-10-29T16:46:12Z
published: 2026-10-29T16:46:12Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/doors"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Doors

FR
    FieldRoutes

# Doors API Reference

Retrieve and search door-to-door sales knocking records, including GPS coordinates, contact status, and employee assignments.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Doors API provides read-only access to door-to-door sales knocking records within the FieldRoutes platform. Each door record represents a physical location visited by a sales representative, capturing the GPS coordinates, contact details, knock status, and associated employee information.

Common use-cases include:

- Retrieving all doors knocked by a specific employee to build performance reports.
- Searching doors within a geographic radius to visualize sales territory coverage on a map.
- Filtering door records by date range to track daily or weekly knocking activity.

**Tip**
    Use the `centerLat`, `centerLng`, and `searchDistance` parameters together to perform geographic proximity searches. The default search radius is 50 miles.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/door/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/door/search HTTP/1.1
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

The following fields are returned in full Door records.

| Field | Type | Description |
| --- | --- | --- |
| `doorID` | int | Unique primary key for the door record. |
| `officeID` | string | The FieldRoutes office that owns this record (derived from employee). |
| `lat` | decimal | Latitude coordinate of the door location. |
| `lng` | decimal | Longitude coordinate of the door location. |
| `timeCreated` | datetime | Timestamp when the door record was created. |
| `dateUpdated` | date | Date the door was last updated. |
| `employeeID` | int | ID of the employee who knocked the door. |
| `name` | string | Name of the contact at the door. |
| `address` | string | Street address of the door. |
| `city` | string | City of the door location. |
| `state` | string | State or province of the door location. |
| `zip` | string | Postal/ZIP code of the door location. |
| `phone` | string | Phone number of the contact. |
| `status` | int | Door contact status: `0` = Not Home, `1` = Call Back, `2` = Gave Pitch, `3` = Made Sale, `4` = Not Interested, `5` = Never Knock. |
| `notes` | string | Free-text notes from the sales representative. |
| `email` | string | Email address of the contact. |
| `callbackTime` | datetime | Scheduled callback time for follow-up visits. |
| `knockCounter` | int | Number of times this door has been knocked. |
| `countryID` | string | Country identifier for the door location. |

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
  "endpoint": "door",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "doorIDs": [101, 102],
  "propertyName": "doorIDs"
}}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "doorIDsNoDataExported": [],
  "doors": [
    {
      "doorID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "doors"
}}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value. |
| `404` | No door record found for the supplied identifier. |
| `500` | Internal server error — contact FieldRoutes support. |

## 7. Full Examples

### Example 1: Search Doors by Employee

```
## Request
POST /api/door/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "employeeID": "42",
  "includeData": "1"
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
  "endpoint": "door",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "doorIDs": [101, 102],
  "propertyName": "doorIDs"
}}
```

### Example 2: Geographic Proximity Search

```
## Request — Find doors within 25 miles of downtown Phoenix
POST /api/door/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "centerLat": "33.4484",
  "centerLng": "-112.074",
  "searchDistance": "25"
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
  "endpoint": "door",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "doorIDs": [101, 102],
  "propertyName": "doorIDs"
}}
```

### Example 3: Get a Specific Door Record

```
## Request
POST /api/door/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "doorIDs": "101"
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
  "endpoint": "door",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "doors": [
    {
      "doorID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "doors"
}}
```
