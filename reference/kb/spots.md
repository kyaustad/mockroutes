---
title: "Spots"
slug: "spots"
updated: 2026-10-16T22:29:43Z
published: 2026-10-16T22:29:43Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/spots"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Spots

FR
    FieldRoutes

# Spots API Reference

Search, retrieve, reserve, release, block, and unblock scheduling spots on technician routes.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Spots API provides access to the **scheduling time slots** on technician routes. A "spot" represents a discrete time window within a route's daily schedule during which a service appointment can be assigned. Spots are the foundation of FieldRoutes' scheduling system — they link routes, appointments, and customers together for each service day.

Each spot belongs to a **route**, which in turn belongs to a **group** (a day's collection of routes). Spots carry capacity information (in minutes), start/end times, and track whether they are blocked (e.g., for lunch breaks), reserved (held temporarily via the API), or occupied by an appointment.

Common use-cases include:

- Searching for available scheduling spots on a given date and office to present to a customer in an online booking flow.
- Retrieving detailed spot data including distance calculations for optimizing route density.
- Reserving a spot temporarily while a customer completes a booking process, preventing double-booking.
- Blocking and unblocking spots for technician breaks, meetings, or other non-service activities.
- Using the lightweight `getSimple` endpoint for high-volume integrations where route-build overhead is not needed.

**Performance Tip**
    The full `getData` endpoint builds route groups to compute floating appointment positions and distance metrics. For large offices this can be expensive. If you only need basic spot metadata (time, capacity, current appointment), use the `skipBuild=1` parameter or call `getSimple` directly. This dramatically reduces processing time and server load.
  **Result Limit**
    The search endpoint returns up to **50,000** spot IDs. The getData endpoint has no hard row limit, but memory is set to 512 MB with a 6-minute execution timeout. For very large result sets, filter by `date`, `routeID`, or `officeIDs` to keep response times manageable.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/spot/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/spot/search HTTP/1.1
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
  **API Scheduling Permission**
    To retrieve only spots on routes where the API is allowed to schedule, use the `apiCanSchedule=1` filter. This checks the `canScheduleRoute` configuration for the API system type.
  

## 3. Data Model

### 3.1 Full Spot Record (getData)

When `getData` is called (without `skipBuild`), the system builds route groups to calculate floating appointment positions, distance to neighboring appointments, and availability. The full record includes proximity data useful for route optimization.

| Field | Type | Description |
| --- | --- | --- |
| `spotID` | int | Primary key for the spot. |
| `routeID` | int | The route this spot belongs to. |
| `date` | date | The calendar date this spot falls on (`YYYY-MM-DD`). |
| `start` | time | Start time of the spot window in the technician's local time (`HH:MM:SS`). |
| `end` | time | End time of the spot window in the technician's local time (`HH:MM:SS`). |
| `spotCapacity` | int | Capacity of the spot for appointments, in minutes. `0` indicates a blocked spot. |
| `description` | string | Human-readable description of the spot. |
| `blockReason` | string | Reason the spot is blocked (e.g., "Lunch", "Break"). Empty string if the spot is not blocked. |
| `currentAppointment` | int | Appointment ID currently assigned to this spot. `null` if empty. |
| `currentAppointmentDuration` | int | Duration of the current appointment in minutes. |
| `subscriptionID` | int | Subscription ID associated with the current appointment. |
| `customerIDs` | array<int> | Customer IDs of appointments on this spot (may have multiple for overbooked spots). |
| `appointmentIDs` | array<int> | Appointment IDs assigned to this spot. |
| `distanceToPrevious` | double | Distance in miles from the reference coordinates to the previous occupied spot's customer location. |
| `previousLat` | double | Latitude of the previous occupied spot's customer (or employee start point, or office). |
| `previousLng` | double | Longitude of the previous occupied spot's customer. |
| `prevCustomer` | int | Customer ID occupying the previous appointment. |
| `prevSpotID` | int | Spot ID of the previous occupied spot. |
| `prevAppointmentID` | int | Appointment ID on the previous occupied spot. |
| `distanceToNext` | double | Distance in miles from the reference coordinates to the next occupied spot's customer location. |
| `nextLat` | double | Latitude of the next occupied spot's customer. |
| `nextLng` | double | Longitude of the next occupied spot's customer. |
| `nextCustomer` | int | Customer ID occupying the next appointment. |
| `nextSpotID` | int | Spot ID of the next occupied spot. |
| `nextAppointmentID` | int | Appointment ID on the next occupied spot. |
| `distanceToClosest` | double | Minimum of `distanceToPrevious` and `distanceToNext`. Useful for finding the tightest-fit spot. |
| `open` | int | `1` if the spot is open (unoccupied and not blocked), `0` otherwise. |
| `apiCanSchedule` | int | `1` if the API system type is authorized to schedule on this spot's route. |
| `assignedTech` | int | Employee ID of the technician assigned to the route. |
| `reserved` | int | `1` if the spot is currently reserved via the reservation system. |
| `reservationEnd` | datetime | Timestamp when the current reservation expires (`YYYY-MM-DD HH:MM:SS`). |
| `lastUpdated` | datetime | Timestamp of the last route update. |
| `dateUpdated` | datetime | Alias for `lastUpdated`. |

### 3.2 Simple Spot Record (getSimple)

The simple record skips the route-building process and returns spot data directly from the database. It omits neighbor-distance calculations and floating appointment positioning, but is significantly faster for large-scale queries.

| Field | Type | Description |
| --- | --- | --- |
| `spotID` | int | Primary key for the spot. |
| `officeID` | int | Office ID that owns the spot. This is the owning office; it is not used as a deleted-customer or global marker. |
| `routeID` | int | Primary key of the route this spot belongs to. |
| `dateUpdated` | datetime | Last time the route was updated. |
| `lastUpdated` | datetime | Alias — last time the route was updated. |
| `date` | date | Calendar date the spot falls on. |
| `start` | time | Start time of the spot in technician's local time. |
| `end` | time | End time of the spot in technician's local time. |
| `spotCapacity` | int | Capacity in minutes. `0` = blocked spot. |
| `description` | string | Spot description. |
| `blockReason` | string | Block reason (e.g., "Lunch"). Empty if not blocked. |
| `currentAppointment` | int | Appointment ID on this spot from the last build. May be inaccurate since getSimple does not rebuild the route. |
| `currentAppointmentDuration` | int | Duration of the current appointment in minutes. |
| `apiCanSchedule` | int | `1` if the API can schedule to this spot's route. |
| `assignedTech` | int | Employee ID of the assigned technician. |
| `reserved` | int | `1` if the spot is currently reserved. |
| `reservationEnd` | datetime | Reservation expiry timestamp. |

## 11. Error Handling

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
  "requestAction": "unblock",
  "endpoint": "spot",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the spotID of the affected record
  "propertyName": "result"
}}
```

### Common Error Scenarios

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint or the requested office. |
| `400` | A required parameter is missing or has an invalid value (e.g., `duration` ≤ 0 for reserve). |
| `404` | Spot not found for the supplied identifier. |
| `500` | Internal server error — contact FieldRoutes support. |

### Endpoint-Specific Errors

| Endpoint | Error Message | Cause |
| --- | --- | --- |
| `reserve` | *"All spotID options are reserved!"* | Every spot in `spotOptions` already has an active reservation. |
| `reserve` | *"Invalid duration"* | The `duration` parameter is zero or negative. |
| `reserve` | *"Failed to create reservation."* | Database error when inserting the reservation row. |
| `release` | *"Spot {id} does not belong to office {id}."* | Spot ownership validation failed for the provided API key. |
| `block` / `unblock` | *"The following spots are not accessible to this key: {ids}"* | One or more spot IDs do not belong to the office associated with the API credentials. |
| `getData` | *"Could not load Groups for given spots."* | The spots could not be resolved to valid route groups (invalid IDs or deleted routes). |

## 12. Full Examples

### Search for Available Spots on a Date

```
## Request
POST /api/spot/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "date": "2026-04-10",
  "apiCanSchedule": 1,
  "reserved": 0,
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
  "endpoint": "spot",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "spotIDs": [101, 102],
  "propertyName": "spotIDs"
}}
```

### Search with Included Data and Distance Filter

```
## Request
POST /api/spot/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "date": "2026-04-10",
  "apiCanSchedule": 1,
  "includeData": 1,
  "latitude": 30.2672,
  "longitude": -97.7431,
  "maxDistance": 15,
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
  "endpoint": "spot",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "spotIDs": [101, 102],
  "propertyName": "spotIDs"
}}
```

### Get Simple Spot Data

```
## Request
POST /api/spot/getSimple HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "spotIDs": [50001, 50002, 50003]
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
  "requestAction": "getSimple",
  "endpoint": "spot",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the spotID of the affected record
  "propertyName": "result"
}}
```

### Reserve a Spot for 15 Minutes

```
## Request
POST /api/spot/reserve HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "duration": 15,
  "spotOptions": [50001, 50002, 50005]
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
  "requestAction": "reserve",
  "endpoint": "spot",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the spotID of the affected record
  "propertyName": "result"
}}
```

### Release a Reservation

```
## Request
POST /api/spot/release HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "spotID": 50001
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
  "requestAction": "release",
  "endpoint": "spot",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the spotID of the affected record
  "propertyName": "result"
}}
```

### Block Spots for Lunch

```
## Request
POST /api/spot/block HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "description": "Lunch",
  "spotIDs": [50010, 50011]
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
  "requestAction": "block",
  "endpoint": "spot",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the spotID of the affected record
  "propertyName": "result"
}}
```

### Unblock Spots

```
## Request
POST /api/spot/unblock HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "spotIDs": [50010, 50011]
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
  "requestAction": "unblock",
  "endpoint": "spot",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the spotID of the affected record
  "propertyName": "result"
}}
```
