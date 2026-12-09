---
title: "Appointments"
slug: "appointments"
updated: 2026-10-16T22:28:45Z
published: 2026-10-16T22:28:45Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/appointments"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Appointments

FR
    FieldRoutes

# Appointments API Reference

Schedule, retrieve, update, complete, and cancel field-service appointments for customers.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Appointments API manages the full lifecycle of field-service appointments in FieldRoutes. An appointment represents a scheduled service visit for a customer, optionally linked to a subscription that defines its pricing and recurrence. Appointments progress through statuses — from **Pending** to **Completed**, **No Show**, **Rescheduled**, or **Cancelled** — and carry detailed completion data such as technician notes, chemical usage, weather conditions, and GPS coordinates.

Common use-cases include:

- Querying upcoming or recently completed appointments to populate a scheduling dashboard or customer portal.
- Creating new appointments on a specific route spot when a customer calls in for service.
- Completing an appointment from a mobile device, including chemical application details, signatures, and weather data.
- Cancelling or rescheduling appointments and tracking cancellation reasons for reporting.
- Syncing appointment data to external CRM, billing, or workforce management systems.

**Tip**
    Use the `includeData=1` parameter on `/search` to retrieve full appointment records in a single request instead of making a separate `/getData` call for each ID. Results are limited to 1,000 records per request.
  **Spot & Route Scheduling**
    When creating or moving appointments, the target spot must belong to a route that allows API scheduling (`canSchedule` must be enabled on the route). Locked routes and reserved spots require additional parameters (`bypassLockedRoute`, `reservation`) to override.
  **Service Plan Restriction**
    Appointments cannot be created for service types that have a `templateType` of `SERVICE_PLAN_TYPE`. Attempting to do so will return an error.
  **Deleted Customers and Negative `officeID`**
    When a customer is deleted, FieldRoutes soft-deletes the customer and its related records by negating their `officeID` (for example, office `5` becomes `-5`). A negative `officeID` therefore indicates the record belongs to a deleted customer; such records are excluded from normal office-scoped queries.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/appointment/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/appointment/search HTTP/1.1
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

The following fields are returned in full Appointment records (via `/getData` or when `includeData=1` is sent with `/search`).

| Field | Type | Description |
| --- | --- | --- |
| `appointmentID` | int | Unique primary key identifying the appointment. |
| `officeID` | int | The FieldRoutes office that owns this appointment. A negative value (e.g. `-5`) indicates the record belongs to a deleted customer. |
| `customerID` | int | The customer this appointment is scheduled for. |
| `subscriptionID` | int | The subscription this appointment belongs to. Appointments linked to subscriptions inherit pricing and reset the subscription's next due date upon completion. `-1` indicates a stand-alone service or reservice not tied to any subscription. |
| `subscriptionRegionID` | int | Region ID of the linked subscription. `-1` for stand-alone services or when no region is assigned. |
| `routeID` | int | The route this appointment is assigned to. |
| `spotID` | int | The time-slot (spot) on the route where this appointment is scheduled. `null` or `0` indicates the appointment is "floating" and not fixed to a specific time slot. |
| `tempSpotID` | int | Temporary spot assignment used during scheduling operations before the appointment is finalized on a permanent spot. |
| `date` | date | The calendar date this appointment is scheduled for (`YYYY-MM-DD`). |
| `start` | time | Start of the arrival time window for the technician (`HH:MM:SS`). |
| `end` | time | End of the arrival time window for the technician (`HH:MM:SS`). |
| `timeWindow` | string | Computed classification of the time window: `AM`, `PM`, `AT` (anytime), or `Timed` (custom window). |
| `duration` | int | Number of minutes this appointment is expected to take. |
| `type` | int | Service type ID defining what kind of service will be performed. Reference the `servicetypes` endpoint for available options. |
| `dateAdded` | datetime | Timestamp when this appointment was originally created. |
| `employeeID` | int | Employee who created or owns this appointment record. |
| `status` | int | Numeric status code: `-2` = Rescheduled, `-1` = Cancelled, `0` = Pending, `1` = Completed, `2` = No Show. |
| `statusText` | string | Human-readable status label: `Cancelled`, `Pending`, `Completed`, `No Show`, or `Re-Scheduled`. |
| `callAhead` | int | Number of minutes before the appointment the technician should call the customer. |
| `isInitial` | int | Whether this is the first (initial/sales anchor) appointment on its subscription. `1` = yes, `0` = no. **Note:** this field is named `isInitial` in responses but `salesAnchor` in search request parameters — they refer to the same value. |
| `subscriptionPreferredTech` | int | Employee ID of the preferred technician set on the parent subscription. `-1` if none is assigned or appointment is a stand-alone service. |
| `completedBy` | int | Employee ID of the user who marked this appointment as completed. This may differ from the technician who actually performed the service. |
| `servicedBy` | int | Employee ID of the technician who physically performed the service. |
| `dateCompleted` | datetime | Timestamp when the appointment was marked as serviced (the action date, not necessarily the scheduled date). |
| `signedByCustomer` | int | `1` if the customer provided a signature at completion, `0` otherwise. |
| `signedByTech` | int | `1` if the technician provided a signature at completion, `0` otherwise. |
| `notes` | string | Customer-facing notes left by the technician upon completion. |
| `officeNotes` | string | Internal notes left by the technician, visible only to office staff. |
| `appointmentNotes` | string | Pre-service notes attached to the appointment (set at scheduling time). |
| `timeIn` | datetime | Technician check-in time recorded via manual input. |
| `timeOut` | datetime | Technician check-out time recorded via manual input. |
| `checkIn` | datetime | Technician check-in time recorded via the check-in button (automated). |
| `checkOut` | datetime | Technician check-out time recorded via the check-out button (automated). |
| `windSpeed` | int | Wind speed in miles per hour at the time of service. `-1` if not recorded. |
| `windDirection` | string | Wind direction using 8-point compass notation (e.g., `N`, `NW`, `SE`). |
| `temperature` | int | Temperature in degrees Fahrenheit at the time of service. |
| `amountCollected` | decimal | Dollar amount the technician reported collecting at the door. |
| `paymentMethod` | int | Method of field payment: `-1` = none, `0` = coupon, `1` = cash, `2` = check, `3` = credit card. |
| `servicedInterior` | int | `1` = interior was serviced, `0` = exterior only. |
| `doInterior` | int | Interior service instruction: `0` = unspecified, `1` = exterior only, `2` = interior needed. |
| `ticketID` | int | Invoice/ticket ID generated when the appointment is completed. |
| `dateCancelled` | datetime | Timestamp when the appointment was cancelled (if applicable). |
| `cancelledBy` | int | Employee ID of the user who cancelled the appointment. |
| `cancellationReasonID` | int | ID referencing the cancellation reason selected when the appointment was cancelled. |
| `rescheduleReasonID` | int | ID referencing the reschedule reason, if the appointment was rescheduled. |
| `reserviceReasonID` | int | ID referencing the reservice reason, if this appointment is a callback/reservice. |
| `additionalTechs` | string | Comma-separated list of employee IDs for additional technicians assigned to this appointment. |
| `assignedTech` | int | Employee ID of the primary technician assigned to the appointment (derived from the route). |
| `latIn` | decimal | GPS latitude recorded when the technician checked in. |
| `latOut` | decimal | GPS latitude recorded when the technician checked out. |
| `longIn` | decimal | GPS longitude recorded when the technician checked in. |
| `longOut` | decimal | GPS longitude recorded when the technician checked out. |
| `lockedBy` | int | Employee ID who locked the appointment to prevent rescheduling. `0` if unlocked. |
| `sequence` | int | Order priority when multiple appointments share the same spot. Lower numbers are serviced first. |
| `originalAppointmentID` | int | If this appointment was created by rescheduling, this references the original appointment ID. |
| `productionValue` | decimal | Production value of the appointment. `-1` means it falls through to the ticket value; if that is also `-1`, it falls through to the service type default. |
| `isCustomProduction` | int | `1` if any ticket linked to this appointment has a manually-set `productionValue` (custom), `0` if all linked tickets are system-derived from `subTotal`. Aggregated across linked tickets for deterministic results. |
| `dueDate` | date | Custom due date for the appointment (`YYYY-MM-DD`). |
| `groupID` | int | The scheduling group this appointment belongs to. |
| `dateUpdated` | datetime | Timestamp of the last modification to this appointment. |
| `welcomeCallStatus` | int | Welcome status indicator for this appointment, mirroring the FieldRoutes UI. `0` = No Call Made, `1` = Welcome Call, `2` = Welcome Letter, `3` = Welcome Checklist, `4` = Welcome SMS. Returns `3` when the Welcome Checklist is 100% complete (`welcomeChecklistCompletion = 100`); otherwise reflects the underlying welcome-call status (`0` when no welcome-call record exists). |
| `autoScheduled` | int | Whether this appointment was created by the parent subscription's `autoSchedule` setting. `0` = manually placed, `&gt;0` = auto-scheduled (the value reflects the auto-schedule iteration the appointment was created under). |
| `welcomeChecklistCompletion` | int | Completion percentage (`0`–`100`) of the Welcome Checklist for this appointment. Returns `null` when no welcome checklist row exists for the appointment. |
| `unitIDs` | array<int> | Array of unit IDs associated with this appointment (for multi-unit customers such as apartment complexes). |

### Conditional / Optional Fields

The following fields are only returned when their corresponding `include*` parameter is sent with the request:

| Field | Type | Requires Parameter | Description |
| --- | --- | --- | --- |
| `cancellationReason` | string | `includeCancellationReason=1` | Free-text cancellation notes entered when the appointment was cancelled. |
| `appointmentCancellationReason` | string | `includeCancellationReason=1` | The named cancellation reason selected from the system's cancellation reason list. |
| `targetPests` | array<int> | `includeTargetPests=1` | Array of target insect IDs associated with this appointment. Insect IDs are configured in Admin > Preferences > Service Related > Target Issues. |
| `customFields` | array | `includeCustomFields=1` | Array of custom field name/value pairs defined for this appointment. |
| `commissionSplit` | array | `includeCommissionSplit=1` | Array of technician commission split records for this appointment. |
| `genericFlagAssignment` | array | `includeGenericFlagAssignments=1` | Array of generic flag assignment objects associated with this appointment. |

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
  "requestAction": "complete",
  "endpoint": "appointment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the appointmentID of the affected record
  "propertyName": "result"
}}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value. |
| `404` | Appointment not found for the supplied ID. |
| `500` | Internal server error — contact FieldRoutes support. |

### Common Validation Errors

| Error Message | Cause |
| --- | --- |
| `Customer {id} does not belong to office {id}.` | The `customerID` is not owned by the authenticated office. |
| `Subscription {id} does not belong to office {id}.` | The `subscriptionID` is not owned by the authenticated office. |
| `Spot {id} is not accessible to the API for inserts.` | The route's `canSchedule` permission is disabled. Use `bypassSchedulePermission=1` to override. |
| `Spot {id} is reserved and the reservation token was not sent!` | The target spot has a reservation. Provide the `reservation` bearer token. |
| `Appointment is locked and is not allowed to change spotID.` | Unlock the appointment before attempting to move it to a different spot. |
| `You cannot create an appointment for this service type [...] since it is a Service Plan.` | Appointments cannot be created for service types with `templateType = SERVICE_PLAN_TYPE`. |
| `Completed appointments cannot be canceled when the period is locked.` | The appointment date falls within a closed accounting period. |
| `Wind Direction {value} is not a cardinal direction.` | Use one of: `N`, `NE`, `E`, `SE`, `S`, `SW`, `W`, `NW`. |
| `Appointment {id} has already been rescheduled.` | Returned by `/reschedule` when the source appointment is already in status `-2`. |
| `Appointment {id} has been cancelled and cannot be rescheduled.` | Returned by `/reschedule` when the source appointment is in status `-1`. |
| `Appointment {id} has been completed and cannot be rescheduled.` | Returned by `/reschedule` when the source appointment is in status `1`. |
| `Appointment {id} is marked as no-show and cannot be rescheduled.` | Returned by `/reschedule` when the source appointment is in status `2`. |
| `Reschedule reason {id} does not belong to office {id}.` | The supplied `rescheduleReasonID` is not owned by the authenticated office. |

## 12. Full Examples

### Search for Upcoming Appointments

```
## Request
POST /api/appointment/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "status": 0,
  "dateStart": "2026-04-06",
  "dateEnd": "2026-04-12",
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
  "endpoint": "appointment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "appointmentIDs": [101, 102],
  "propertyName": "appointmentIDs"
}}
```

### Create an Appointment on a Specific Spot

```
## Request
POST /api/appointment/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "customerID": 8823,
  "type": 5,
  "spotID": 77210,
  "subscriptionID": 3021,
  "duration": 30,
  "notes": "Customer requested interior treatment",
  "doInterior": 2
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
  "endpoint": "appointment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the appointmentID of the affected record
  "propertyName": "result"
}}
```

### Complete an Appointment with Chemical Data

```
## Request
POST /api/appointment/complete HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "appointmentID": 45001,
  "status": 1,
  "completionNotes": "Treated perimeter and interior baseboards",
  "timeIn": "2026-04-07 09:15:00",
  "timeOut": "2026-04-07 09:45:00",
  "temperature": 72,
  "windSpeed": 5,
  "windDirection": "NW",
  "servicedInterior": 1,
  "chemicals[0][chemicalID]": 12,
  "chemicals[0][amount]": 2,
  "chemicals[0][unit]": "oz",
  "chemicals[0][applicationMethod]": "Spray"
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
  "requestAction": "complete",
  "endpoint": "appointment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the appointmentID of the affected record
  "propertyName": "result"
}}
```

### Cancel an Appointment

```
## Request
POST /api/appointment/cancel HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "appointmentID": 45002,
  "cancelReason": "Customer not home",
  "cancelledBy": 142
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
  "requestAction": "cancel",
  "endpoint": "appointment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the appointmentID of the affected record
  "propertyName": "result"
}}
```

### Reschedule an Appointment to a New Spot

```
## Request
POST /api/appointment/reschedule HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "appointmentID": 45003,
  "spotID": 77300,
  "duration": 45,
  "notes": "Rescheduled per customer request",
  "rescheduleReasonID": 12,
  "rescheduleReasonNotes": "Customer not home"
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
  "requestAction": "reschedule",
  "endpoint": "appointment",
  "success": true,
  "processingTime": "18 milliseconds",
  "count": 1,
  "result": 45117,   // appointmentID of the newly created appointment; original 45003 is now status -2
  "propertyName": "result"
}}
```
