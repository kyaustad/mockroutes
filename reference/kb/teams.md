---
title: "Teams"
slug: "teams"
updated: 2026-10-16T22:29:46Z
published: 2026-10-16T22:29:46Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/teams"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Teams

FR
    FieldRoutes

# Teams API Reference

Retrieve team records including membership and leadership information for sales and office teams.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Teams API provides read-only access to **team** records in FieldRoutes. Teams group employees together under a leader for organizational, reporting, and commission purposes. There are two team types: **Office Teams** (type 0) used for operations, and **Sales Teams** (type 2) used for sales tracking and leaderboards.

Common use-cases include:

- Listing all sales teams for an office to display on a leaderboard or dashboard.
- Retrieving team membership details to assign work or calculate commissions.
- Synchronizing team structures with an external CRM or HR system.

**Tip**
    This is a read-only endpoint. Teams can only be created and modified through the FieldRoutes application UI. By default, the search filter returns only Sales Teams (type 2).
  **Global vs. Office-Specific Records**
    A record with `officeID = -1` is global and available to all offices rather than belonging to a single office. Office-specific records are visible only to their owning office. When querying, filter by `officeIDs` to retrieve the correct set for your context.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/team/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/team/search HTTP/1.1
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

The following fields are returned in full Team records.

| Field | Type | Description |
| --- | --- | --- |
| `teamID` | int | Unique primary key of the team. |
| `officeID` | int | The FieldRoutes office this team belongs to. A value of `-1` indicates a global record available to all offices. |
| `name` | string | Display name of the team. |
| `teamLeader` | int | Employee ID of the designated team leader. `null` if no leader is assigned. |
| `employeeIDs` | array<int> | Array of employee IDs that are members of this team, sorted in ascending order. |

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
  "endpoint": "team",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "teams": [
    {
      "teamID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "teams"
}}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value. |
| `404` | Team not found for the supplied identifier. |
| `500` | Internal server error -- contact FieldRoutes support. |

## 7. Full Examples

### Example 1: Search all sales teams for an office

```
## Request
POST /api/team/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "type": 2,
  "includeData": 1,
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
  "endpoint": "team",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "teamIDs": [101, 102],
  "propertyName": "teamIDs"
}}
```

### Example 2: Find teams that a specific employee belongs to

```
## Request
POST /api/team/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "includeData": 1,
  "employeeIDs": [55]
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
  "endpoint": "team",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "teamIDs": [101, 102],
  "propertyName": "teamIDs"
}}
```

### Example 3: Get a specific team by ID

```
## Request
POST /api/team/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "teamID": 5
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
  "endpoint": "team",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "teams": [
    {
      "teamID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "teams"
}}
```
