---
title: "Time Clock Categorys"
slug: "time-clock-categorys"
updated: 2026-10-16T22:29:50Z
published: 2026-10-16T22:29:50Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/time-clock-categorys"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Time Clock Categorys

FR
    FieldRoutes

# Time Clock Categorys API Reference

Search and retrieve time clock categories used to classify employee clock-in and clock-out entries.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The **Time Clock Categorys** API provides read-only access to the clock categories configured for your offices. Clock categories classify employee time-clock entries (e.g., "Drive Time", "Break", "Training") and control whether time logged under them is considered paid or unpaid.

Common use-cases include:

- Retrieving all available clock categories to populate a time-tracking dropdown in an external application.
- Filtering categories by office to display only those relevant to a specific branch location.
- Synchronizing paid vs. unpaid category classifications with an external payroll system.

**Read-Only Endpoint**
    This endpoint supports `search` and `getData` operations only. Categories are managed through the FieldRoutes admin interface.
  **Global Categories**
    Categories with `officeID = -1` are global system categories available to all offices. When filtering by `officeIDs`, global categories are automatically included in the results.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/timeClockCategory/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/timeClockCategory/search HTTP/1.1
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

The following fields are returned in full Time Clock Category records. The underlying database table is `clockCategories` (aliased as `tcc`).

| Field | Type | Description |
| --- | --- | --- |
| `clockCategoryID` | int | Primary key. Unique identifier for the clock category. |
| `officeID` | int | The FieldRoutes office that owns this category. `-1` indicates a global category available to all offices. |
| `visible` | int | Whether the category is visible to staff. `1` = visible, `0` = hidden. |
| `allowOnClockIn` | int | Whether this category is allowed on initial clock-in. `1` = allowed, `0` = not allowed (only available for mid-shift category changes). |
| `systemReserved` | int | `1` = system-reserved category that cannot be deleted or changed. `0` = user-defined category. |
| `paid` | int | `1` for paid categories, `0` for unpaid categories. Clock entries with no category association are considered paid by default. |
| `description` | string | Description or display name associated with the clock category (e.g., "Drive Time", "Break", "Training"). |
| `dateUpdated` | datetime | Timestamp when this category was last changed. |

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
  "endpoint": "timeClockCategory",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "timeClockCategorys": [
    {
      "clockCategoryID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "timeClockCategorys"
}}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value (e.g., non-integer `clockCategoryID`). |
| `404` | Record not found for the supplied `clockCategoryID`, or the category does not belong to an accessible office. |
| `500` | Internal server error -- contact FieldRoutes support. |

**Empty Results vs. Errors**
    A search that matches zero records returns `success: true` with an empty `ids` array and `count: 0`. Only structural problems (bad credentials, invalid parameters) produce error responses.
  

## 7. Full Examples

### Example 1: Search All Visible Paid Categories for an Office

```
## Request
POST /api/timeClockCategory/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "visible": 1,
  "paid": 1,
  "includeData": 1,
  "officeIDs": [42]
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
  "endpoint": "timeClockCategory",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "timeClockCategoryIDs": [101, 102],
  "propertyName": "timeClockCategoryIDs"
}}
```

### Example 2: Search for Clock-In Eligible Categories

```
## Request
POST /api/timeClockCategory/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "allowOnClockIn": 1,
  "visible": 1,
  "officeIDs": [42]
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
  "endpoint": "timeClockCategory",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "timeClockCategoryIDs": [101, 102],
  "propertyName": "timeClockCategoryIDs"
}}
```

### Example 3: Get a Single Category by ID

```
## Request
POST /api/timeClockCategory/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "clockCategoryID": 5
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
  "endpoint": "timeClockCategory",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "timeClockCategorys": [
    {
      "clockCategoryID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "timeClockCategorys"
}}
```

### Example 4: Filter by System-Reserved Categories Only

```
## Request
POST /api/timeClockCategory/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "systemReserved": 1,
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
  "endpoint": "timeClockCategory",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "timeClockCategoryIDs": [101, 102],
  "propertyName": "timeClockCategoryIDs"
}}
```

### Example 5: Search Categories Updated After a Specific Date

```
## Request
POST /api/timeClockCategory/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "dateUpdated": "2025-06-01",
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
  "endpoint": "timeClockCategory",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "timeClockCategoryIDs": [101, 102],
  "propertyName": "timeClockCategoryIDs"
}}
```
