---
title: "Licenses"
slug: "licenses"
updated: 2026-10-16T22:29:21Z
published: 2026-10-16T22:29:21Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/licenses"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Licenses

FR
    FieldRoutes

# Licenses API Reference

Manage employee licenses -- create, retrieve, update, and delete license records associated with employees.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Licenses API manages **employee license records** within the FieldRoutes platform. Each license is associated with an employee and may include a license number, state associations, skill associations, and a WDO (Wood Destroying Organism) license designation.

Common use-cases include:

- Retrieving all licenses held by a specific employee to verify compliance and certification status.
- Creating a new license record when an employee obtains a pest control or WDO license in a new state.
- Updating license details such as license number, associated states, or skills when certifications change.
- Removing expired or revoked license records from the system.

**Tip**
    Use the `employeeIDs` filter on the search endpoint to quickly retrieve all licenses belonging to one or more employees, rather than fetching all licenses and filtering client-side.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/license/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/license/search HTTP/1.1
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

The following fields are returned in full License records. The `licenses` table stores one row per employee license.

| Field | Type | Description |
| --- | --- | --- |
| `licenseID` | int | Unique primary key identifying the license record. |
| `employeeID` | int | The ID of the employee who holds this license. References the `employees` table. |
| `licenseNumber` | string | The official license number issued by the licensing authority. |
| `isWDOLicense` | int | Flag indicating whether this is a Wood Destroying Organism (WDO) license. `1` = WDO license, `0` = standard license. |

**Related Data**
    Licenses can be associated with **states** and **skills** via the `states` and `skills` parameters during creation. These associations are managed through separate linking tables and are not returned as columns in the license data model directly.
  

## 9. Error Handling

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
  "requestAction": "delete",
  "endpoint": "license",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```

Business-logic rejections (e.g. ownership validation failures) return HTTP `200` with `success: false` and a descriptive error message. Always check the `success` flag, not only the HTTP status.

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access the license endpoint. |
| `400` | A required parameter is missing or has an invalid value (e.g. non-numeric `employeeID`, missing `licenseNumber`). |
| `404` | No license found for the supplied `licenseID`. |
| `200` + `success:false` | Business rule violation -- see the `error` field for details (e.g. employee ownership mismatch). |
| `500` | Internal server error -- contact FieldRoutes support. |

### Common Validation Errors

| Condition | Message |
| --- | --- |
| Employee does not belong to your office | `"Employee {employeeID} does not belong to office {officeID}."` |
| Skill does not belong to your office | `"Skill {skillID} does not belong to office {officeID}."` |
| Missing required parameter | `"Missing required parameter: {parameterName}"` |

## 10. Full Examples

### Example 1: Search Licenses by Employee

```
## Request
POST /api/license/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "includeData": 1,
  "employeeIDs": [205]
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
  "endpoint": "license",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "licenseIDs": [101, 102],
  "propertyName": "licenseIDs"
}}
```

### Example 2: Get a Single License

```
## Request
POST /api/license/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "licenseID": 10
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
  "endpoint": "license",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "licenses": [
    {
      "licenseID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "licenses"
}}
```

### Example 3: Create a New License

```
## Request
POST /api/license/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "employeeID": 205,
  "licenseNumber": "GA-PC-2025-0099",
  "isWDOLicense": 0,
  "states": "10,15",
  "skills": "3,7"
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
  "requestAction": "create",
  "endpoint": "license",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the licenseID of the affected record
  "propertyName": "result"
}}
```

### Example 4: Update a License Number

```
## Request
POST /api/license/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "licenseID": 42,
  "licenseNumber": "GA-PC-2025-0100",
  "states": "10,15,22"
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
  "endpoint": "license",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the licenseID of the affected record
  "propertyName": "result"
}}
```

### Example 5: Delete Licenses

```
## Request
POST /api/license/delete HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "licenseIDs": [10, 11]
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
  "requestAction": "delete",
  "endpoint": "license",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```
