---
title: "Time Clocks"
slug: "time-clocks"
updated: 2026-10-16T22:29:51Z
published: 2026-10-16T22:29:51Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/time-clocks"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Time Clocks

FR
    FieldRoutes

# Time Clocks API Reference

Retrieve employee time clock entries including clock-in/out times, categories, and paid/unpaid status.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Time Clocks API provides read-only access to **time clock entries** for employees in FieldRoutes. Each entry records a clock-in and clock-out event, optionally categorized by a clock category that determines whether the time is paid or unpaid. All timestamps are stored in **server time (PST)**.

Common use-cases include:

- Exporting employee hours to an external payroll system for processing.
- Building labor-cost reports that distinguish paid vs. unpaid time (e.g., breaks, training).
- Auditing clock-in/out records for compliance and overtime tracking.

**Time Zone Note**
    All `timeIn` and `timeOut` values are returned in server time (PST/PDT). Convert to local time zones as needed for display or payroll calculations.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/timeClock/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/timeClock/search HTTP/1.1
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

The following fields are returned in full Time Clock records.

| Field | Type | Description |
| --- | --- | --- |
| `entryID` | int | Unique primary key of the time clock entry. |
| `employeeID` | int | The employee this time clock entry applies to. |
| `officeID` | int | The FieldRoutes office where the entry was recorded. This is the owning office; it is not used as a deleted-customer or global marker. |
| `timeIn` | datetime | Clock-in timestamp in server time (PST). |
| `timeOut` | datetime | Clock-out timestamp in server time (PST). May be `null` or `0000-00-00 00:00:00` if the employee has not clocked out yet. |
| `clockCategoryID` | int | Foreign key to the clock category used for this entry. `0` if no category is assigned. |
| `paid` | int | Paid status: `1` = paid time, `0` = unpaid time. Entries without a clock category default to paid (`1`). |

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
  "endpoint": "timeClock",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "timeClocks": [
    {
      "entryID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "timeClocks"
}}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value. |
| `404` | Time clock entry not found for the supplied identifier. |
| `500` | Internal server error -- contact FieldRoutes support. |

## 7. Full Examples

### Example 1: Search all time clock entries for an employee

```
## Request
POST /api/timeClock/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "includeData": 1,
  "employeeIDs": [42]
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
  "endpoint": "timeClock",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "timeClockIDs": [101, 102],
  "propertyName": "timeClockIDs"
}}
```

### Example 2: Search only paid entries for an office

```
## Request
POST /api/timeClock/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "paid": 1,
  "officeIDs": [1]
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
  "endpoint": "timeClock",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "timeClockIDs": [101, 102],
  "propertyName": "timeClockIDs"
}}
```

### Example 3: Get a single time clock entry

```
## Request
POST /api/timeClock/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "entryID": 302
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
  "endpoint": "timeClock",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "timeClocks": [
    {
      "entryID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "timeClocks"
}}
```
