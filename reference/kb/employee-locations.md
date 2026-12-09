---
title: "Employee Locations"
slug: "employee-locations"
updated: 2026-10-16T22:29:11Z
published: 2026-10-16T22:29:11Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/employee-locations"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Employee Locations

FR
    FieldRoutes

# Employee Locations API Reference

Retrieve and search employee GPS check-in records to track field technician locations in real time.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Employee Locations API provides read-only access to GPS check-in records for field employees. Each record captures the latitude, longitude, and timestamp of an employee's location check-in, enabling real-time tracking and historical route analysis.

Common use-cases include:

- Building a live map of field technician positions for dispatch coordination.
- Generating historical route reports to analyze technician drive time and efficiency.
- Verifying employee presence at a customer site during a specific time window.

**Tip**
    The `time` field is stored as a Unix timestamp (integer). Convert it to a human-readable date using standard epoch-to-datetime functions in your programming language.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/employeeLocation/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/employeeLocation/search HTTP/1.1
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

The following fields are returned in full Employee Location records.

| Field | Type | Description |
| --- | --- | --- |
| `locationID` | int | Unique primary key for the location check-in record. |
| `employeeID` | int | ID of the employee who performed the check-in. |
| `officeID` | int | The FieldRoutes office this record belongs to. This is the owning office; it is not used as a deleted-customer or global marker. |
| `time` | int | Unix timestamp of when the location check-in took place. |
| `latitude` | decimal | Latitude coordinate of the check-in location. |
| `longitude` | decimal | Longitude coordinate of the check-in location. |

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
  "endpoint": "employeeLocation",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "employeeLocationIDs": [101, 102],
  "propertyName": "employeeLocationIDs"
}}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "employeeLocationIDsNoDataExported": [],
  "employeeLocations": [
    {
      "locationID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "employeeLocations"
}}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value. |
| `404` | No location record found for the supplied identifier. |
| `500` | Internal server error — contact FieldRoutes support. |

## 7. Full Examples

### Example 1: Search Locations by Employee

```
## Request
POST /api/employeeLocation/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "employeeID": "15",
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
  "endpoint": "employeeLocation",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "employeeLocationIDs": [101, 102],
  "propertyName": "employeeLocationIDs"
}}
```

### Example 2: Search by Time Range

```
## Request — Find check-ins within a specific time window
POST /api/employeeLocation/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "employeeID": "15",
  "time": "1775145600"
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
  "endpoint": "employeeLocation",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "employeeLocationIDs": [101, 102],
  "propertyName": "employeeLocationIDs"
}}
```

### Example 3: Get Specific Location Records

```
## Request
POST /api/employeeLocation/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "locationIDs": ["501", "502"]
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
  "endpoint": "employeeLocation",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "employeeLocations": [
    {
      "locationID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "employeeLocations"
}}
```
