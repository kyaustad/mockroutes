---
title: "Update"
slug: "appointments-update"
updated: 2026-10-16T22:29:57Z
published: 2026-10-16T22:29:57Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/appointments-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 7. Update

POST
    /api/appointment/update

Modifies an existing appointment. All parameters from `/create` are accepted but are optional — only the fields you send will be updated (piecewise update). Additionally, you can update completion data and change the appointment status.

**Locked Appointments**
    If an appointment is locked (`lockedBy != 0`), you cannot change its `spotID` until it is unlocked first.
  **Closed Period Protection**
    Completed appointments cannot be cancelled via status update when the appointment's date falls within a closed accounting period.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `appointmentID` | int | Yes | Primary key of the appointment to update. Must belong to the authenticated office. |
| `status` | int | No | Change the appointment status. `0` = Pending (un-complete), `1` = Completed, `2` = No Show. Setting to `1` triggers full completion; setting to `0` un-completes; setting to `2` marks as No Show (requires `cancelledBy`). |
| `cancelledBy` | int | Conditional | Required when setting `status=2` (No Show). Employee ID of the person marking the appointment. |
| `timeIn` | datetime | No | Update the technician's manual check-in time on the completion record. |
| `timeOut` | datetime | No | Update the technician's manual check-out time on the completion record. |
| `checkIn` | datetime | No | Update the automated check-in timestamp. |
| `checkOut` | datetime | No | Update the automated check-out timestamp. |
| `windSpeed` | int | No | Wind speed in MPH. Must be a numeric value. |
| `windDirection` | string | No | Wind direction. Must be one of: `N`, `NW`, `NE`, `S`, `SW`, `SE`, `W`, `E`. |
| `temperature` | int | No | Temperature in degrees Fahrenheit. Must be numeric. Send empty string to clear. |
| All other parameters from **Create** are also accepted (customerID, type, spotID, routeID, etc.) — all are optional for update. |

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
  "requestAction": "update",
  "endpoint": "appointment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the appointmentID of the affected record
  "propertyName": "result"
}}
```
