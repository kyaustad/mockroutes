---
title: "Routes"
slug: "routes"
updated: 2026-10-16T22:29:36Z
published: 2026-10-16T22:29:36Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/routes"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Routes

FR
    FieldRoutes

# Routes API Reference

Search, retrieve, create, update, and delete technician routes and manage route distance scoring.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Routes API manages **technician routes** — scheduled daily assignments that group appointments for a technician on a given date. Routes are organized within **groups** (which belong to a **day**), and can be associated with route templates, scheduling permissions, and capacity metrics.

Each route belongs to a specific office and date, is optionally assigned to a technician, and tracks geographic data (average latitude/longitude of scheduled customers), distance scoring, and estimated driving and appointment durations.

Common use-cases include:

- Searching for available routes on a given date range to schedule new appointments via an external booking system.
- Retrieving route details including distance calculations from a specific location to find the nearest route for a customer.
- Creating new routes for a date and assigning a technician, typically when expanding capacity for a busy day.
- Updating route distance scores after appointments have been optimized or reordered.
- Filtering routes by team membership and scheduling permissions to populate a self-service scheduling flow.

**Tip**
    Use the `includeData` flag on `/search` to retrieve full route records in a single request. When combined with `latitude` and `longitude` parameters, the response includes `averageDistance` calculations, enabling you to sort routes by proximity to a customer without additional API calls.
  **Search Limit**
    The search endpoint returns a maximum of **50,000 route IDs**. The getData endpoint returns a maximum of **1,000 full records** per request.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/route/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/route/search HTTP/1.1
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

The following fields are returned in full route records (via `getData` or `search` with `includeData=1`). Route data is aggregated from the `routes`, `groups`, `days`, `appointments`, `customers`, `techAssignments`, and `canScheduleRoute` tables.

| Field | Type | Description |
| --- | --- | --- |
| `routeID` | int | Primary key. Unique identifier for the route. |
| `title` | string | Subtitle / display name for the route card in the scheduling UI. |
| `templateID` | int | Foreign key to the route template used when this route was created. Immutable after creation. |
| `dateAdded` | datetime | Timestamp when the route was created. |
| `addedBy` | int | Employee ID of the user who created this route. |
| `officeID` | int | The FieldRoutes office that owns this route. This is the owning office; it is not used as a deleted-customer or global marker. |
| `groupID` | int | Foreign key to the group this route belongs to. Groups organize routes within a day. |
| `groupTitle` | string | Display title of the group associated with this route. |
| `date` | date | The scheduled date for this route (`YYYY-MM-DD`). |
| `dayNotes` | string | Notes attached to the day record (shared across all routes on that day). |
| `dayAlert` | string | Alert text for the day (displayed prominently in the scheduling UI). |
| `dayID` | int | Foreign key to the day record. |
| `additionalTechs` | string | Comma-separated employee IDs of additional technicians assigned to this route via tech assignments. |
| `assignedTech` | int | Employee ID of the primary technician assigned to this route. `0` means no technician is assigned. |
| `apiCanSchedule` | int | `1` when the API has permission to schedule appointments on this route, `0` otherwise. |
| `scheduleTeams` | string | Comma-separated team IDs that have scheduling permission for this route. |
| `scheduleTypes` | string | Comma-separated system type codes that can schedule on this route. Values: `0` = office staff, `1` = technicians, `2` = sales, `3` = API. |
| `averageLatitude` | decimal | Average latitude of all customers with appointments on this route. `null` if no appointments exist. |
| `averageLongitude` | decimal | Average longitude of all customers with appointments on this route. `null` if no appointments exist. |
| `averageDistance` | decimal | Great-circle distance (in miles) from the supplied latitude/longitude (or office location) to the route's average customer position. Useful for finding the nearest available route. |
| `dateUpdated` | datetime | Timestamp of the last update to this route. |
| `distanceScore` | int | Cached distance optimization score for the route. Updated via `updateDistanceScore`. |
| `estimatedAppointmentsDurationMinutes` | int | Total estimated duration of all appointments on this route, in minutes. |
| `estimatedDrivingDurationSeconds` | int | Estimated total driving time between appointments on this route, in seconds. |
| `capacityEstimateValue` | int | Remaining capacity for this route in the office's configured capacity units. |
| `lockedRoute` | int | Lock status. `1` = route is locked (no further scheduling changes allowed), `0` = unlocked. |
| `totalDistance` | int | Total distance of the route across all appointments. |

## 10. Error Handling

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
  "endpoint": "route",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```

Business-logic rejections (e.g. validation failures) return HTTP `200` with `success: false` and a descriptive message. Always check the `success` flag, not only the HTTP status.

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access the routes endpoint. |
| `400` | A required parameter is missing or has an invalid value (e.g. non-numeric ID, invalid date format). |
| `404` | Route not found for the supplied identifier. |
| `200` + `success:false` | Business rule violation — see the error message for details. |
| `500` | Internal server error — contact FieldRoutes support. |

### Common Validation Errors

| Condition | Error Message |
| --- | --- |
| Template does not belong to office | `Template {id} does not belong to office {officeID}.` |
| Group does not belong to office | `Group {id} does not belong to office {officeID}.` |
| Route does not belong to office | `Route {id} does not belong to office {officeID}.` |
| Employee does not belong to office | `Employee {id} does not belong to office {officeID}.` |
| Technician already has a route on the day | `Tech has a route on this day! {existingRouteID}` |
| Group not found and auto-create disabled | `Group does not exist and autoCreateGroup is set to 0` |
| Group ID conflicts with date/template | `groupID and date do not match` |
| Route creation failed | `Could not create route!` |
| Route not found for update | `Unable to get route {id} for update` |
| routeIDs not an array | `routeIDs array expected` |

## 11. Full Examples

### Example 1: Search Routes for a Date Range

```
## Request
POST /api/route/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "dateStart": "2026-04-10",
  "dateEnd": "2026-04-12",
  "apiCanSchedule": 1,
  "lockedRoute": 0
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
  "endpoint": "route",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "routeIDs": [101, 102],
  "propertyName": "routeIDs"
}}
```

### Example 2: Get Route Data with Distance Calculation

```
## Request
POST /api/route/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "latitude": 32.9483,
  "longitude": -96.7299,
  "maxDistance": 15,
  "routeIDs": [4501, 4502]
}
```

### Example 3: Create a New Route

```
## Request
POST /api/route/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "date": "2026-04-15",
  "templateID": 12,
  "assignedTech": 87,
  "title": "Afternoon Route"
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
  "endpoint": "route",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "routes": [
    {
      "routeID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "routes"
}}
```

### Example 4: Update a Route's Assigned Technician

```
## Request
POST /api/route/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "routeID": 4501,
  "assignedTech": 92,
  "title": "Morning Route A"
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
  "endpoint": "route",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the routeID of the affected record
  "propertyName": "result"
}}
```

### Example 5: Recalculate Distance Scores

```
## Request
POST /api/route/updateDistanceScore HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "routeIDs": [4501, 4502]
}
```

### Example 6: Delete a Route

```
## Request
POST /api/route/delete HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "routeID": 4520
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
  "endpoint": "route",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the routeID of the affected record
  "propertyName": "result"
}}
```

### Example 7: Search Routes by Employee Team

```
## Request — find routes schedulable by employee 45's team, excluding global sales routes
POST /api/route/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "dateStart": "2026-04-10",
  "dateEnd": "2026-04-10",
  "employeeTeams": 45,
  "excludeGlobalSalesTeam": 1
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
  "endpoint": "route",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "routeIDs": [101, 102],
  "propertyName": "routeIDs"
}}
```
