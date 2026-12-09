---
title: "Reschedule"
slug: "appointments-reschedule"
updated: 2026-10-16T22:29:57Z
published: 2026-10-16T22:29:57Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/appointments-reschedule"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Reschedule

## 10. Reschedule

POST
    /api/appointment/reschedule

Reschedules an existing appointment to a new spot or time. Internally this **creates a new appointment** and marks the original as rescheduled (`status = -2`), preserving an audit link via the new appointment's `originalAppointmentID`. Use this in preference to `/update` when moving an appointment, because it carries forward the reschedule reason and keeps the original record intact for reporting.

**Field Defaulting**
    Every field other than `appointmentID` and `spotID` is optional. Any field you omit is copied from the original appointment. Send only the values that should actually change.
  **Status Restrictions**
    Only appointments in `Pending` status (`0`) can be rescheduled. Attempting to reschedule an appointment that is already **Rescheduled** (`-2`), **Cancelled** (`-1`), **Completed** (`1`), or **No Show** (`2`) returns a validation error.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `appointmentID` | int | Yes | The appointment to reschedule. Must belong to the authenticated office and be in `Pending` status. |
| `spotID` | int | Yes | The route spot that the new appointment will occupy. The spot's route must allow API scheduling (or you must supply `bypassSchedulePermission`). |
| `subscriptionID` | int | No | Subscription the new appointment belongs to. Defaults to the original appointment's value. |
| `type` | int | No | Service type ID (`typeID`) for the new appointment. Defaults to the original appointment's value. |
| `start` | time | No | Start of the appointment time window. Defaults to the original appointment's value. |
| `end` | time | No | End of the appointment time window. Defaults to the original appointment's value. |
| `duration` | int | No | Length of the appointment in minutes. Defaults to the original appointment's value. |
| `employeeID` | int | No | Employee that the appointment is recorded against. Defaults to the original appointment's value. |
| `notes` | string | No | Appointment notes. Defaults to the original appointment's notes when omitted or empty. |
| `assignedTech` | int | No | Employee ID of the technician assigned to the appointment. Defaults to the original appointment's value. |
| `callAhead` | int | No | Minutes ahead of the start time to call the customer. Defaults to the original appointment's value. |
| `doInterior` | int | No | Interior service flag. Allowed values: `0` (unspecified), `1` (Exterior only), `2` (Interior needed). Defaults to the original appointment's value. |
| `rescheduleReasonID` | int | No | ID from the `appointmentRescheduleReasons` table. Must belong to the authenticated office when provided. |
| `rescheduleReasonNotes` | string | No | Free-text notes accompanying the reschedule reason. |
| `bypassLockedRoute` | int | No | Set to `1` to schedule onto a locked route. Defaults to `0`. |
| `bypassSchedulePermission` | int | No | Set to `1` to bypass the route's `canSchedule` API permission. Defaults to `0`. |

### Response

Returns the `appointmentID` of the newly created (rescheduled) appointment. The original appointment is left in place with its status set to `-2` (Rescheduled), and the new appointment's `originalAppointmentID` points back to it.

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
  "requestAction": "reschedule",
  "endpoint": "appointment",
  "success": true,
  "processingTime": "18 milliseconds",
  "count": 1,
  "result": 45117,   // appointmentID of the newly created appointment
  "propertyName": "result"
}}
```
