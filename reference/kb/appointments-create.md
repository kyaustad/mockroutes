---
title: "Create"
slug: "appointments-create"
updated: 2026-10-16T22:29:57Z
published: 2026-10-16T22:29:57Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/appointments-create"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create

## 6. Create

POST
    /api/appointment/create

Creates a new appointment for a customer. The appointment is placed on a route based on the `spotID` (preferred) or `routeID` provided. Default values for duration, time window, and other properties are derived from the service type and subscription configuration when not explicitly supplied.

Bulk rate limit: **100 requests per batch.**

**Service Plan Restriction**
    You cannot create appointments for service types with a `templateType` of `SERVICE_PLAN_TYPE`. The request will be rejected with an error.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `customerID` | int | Yes | The customer this appointment is for. Must belong to the authenticated office. |
| `type` | int | Yes | Service type ID defining the kind of service to perform. Must belong to the authenticated office. Cannot be a `SERVICE_PLAN_TYPE`. |
| `spotID` | int | Recommended | The spot (time-slot) to place the appointment in. When provided, `routeID`, `groupID`, and `dayID` are automatically derived. The spot's route must allow API scheduling unless `bypassSchedulePermission=1` is sent. |
| `routeID` | int | No | Place the appointment on a specific route. If `spotID` is also provided, `spotID` takes precedence. The route's day and group are auto-filled. |
| `subscriptionID` | int | No | Link the appointment to a subscription. Defaults to `-1` (stand-alone service). Must belong to the specified customer. |
| `start` | time | No | Start of the arrival time window (`HH:MM:SS`). Inherited from service type defaults if not set. |
| `end` | time | No | End of the arrival time window (`HH:MM:SS`). Inherited from service type defaults if not set. |
| `duration` | int | No | Appointment duration in minutes. Inherited from service type defaults if not set. |
| `employeeID` | int | No | Employee who owns this appointment record. Defaults to the API-authenticated employee. |
| `assignedTech` | int | No | Employee ID of the technician assigned. When `spotID` is set, the assigned tech is auto-derived from the route. |
| `notes` | string | No | Pre-service notes to attach to the appointment. |
| `callAhead` | int | No | Number of minutes ahead of arrival to call the customer. |
| `doInterior` | int | No | Interior service instruction: `0` = unspecified (default), `1` = exterior only, `2` = interior needed. |
| `targetPests` | string | No | Comma-separated list of target insect IDs to associate with this appointment. |
| `sequence` | int | No | Order priority when multiple appointments share a spot. Defaults to `1`. |
| `servicedBy` | int | No | Employee ID of the technician who completed the service (if creating a pre-completed appointment). |
| `completedBy` | int | No | Employee ID who marked the appointment as serviced. |
| `lock` | int | No | Lock or unlock the appointment after creation. `1` = lock, `0` = unlock. |
| `lockedBy` | int | No | Employee ID to attribute the lock to. If set without `lock`, the appointment is automatically locked by this employee. |
| `groupID` | int | No | Override the scheduling group. Normally auto-derived from `spotID` or `routeID`. |
| `rejectOccupiedSpots` | int | No | Send as `1` to reject the request if the target spot is already occupied by any appointment (fixed or floating). Default: `0`. |
| `rejectFixedOccupiedSpots` | int | No | Send as `1` to reject the request only if the target spot is occupied by a fixed-to-spot appointment. Default: `0`. |
| `reservation` | string | No | Encrypted bearer token required when the target spot has been reserved. The token must match the spot ID and must not be expired. |
| `bypassLockedRoute` | int | No | Send as `1` to ignore the route's locked status and schedule anyway. Default: `0`. |
| `bypassSchedulePermission` | int | No | Send as `1` to ignore the route's API scheduling permission and schedule anyway. Default: `0`. |

### Response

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
  "requestAction": "create",
  "endpoint": "appointment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the appointmentID of the affected record
  "propertyName": "result"
}}
```
