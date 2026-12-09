---
title: "Complete"
slug: "appointments-complete"
updated: 2026-10-16T22:29:57Z
published: 2026-10-16T22:29:57Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/appointments-complete"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Complete

## 9. Complete

POST
    /api/appointment/complete

Completes an appointment with full service details, including technician notes, chemical usage, weather conditions, GPS coordinates, and signatures. This endpoint mirrors the mobile completion workflow and triggers all associated business logic (invoicing, subscription next-service-date updates, etc.).

**Idempotent Re-completion**
    Calling `/complete` on an already-completed appointment will update its completion data. Previously recorded values are preserved for any fields not included in the new request.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `appointmentID` | int | Yes | The appointment to complete. Must belong to the authenticated office. |
| `status` | int | No | Status to set. `0` = Pending, `1` = Completed (default), `2` = No Show. |
| `completionNotes` | string | No | Customer-facing notes from the technician (e.g., service summary). |
| `officeNotes` | string | No | Internal notes visible only to office staff. |
| `flagNotes` | string | No | Notes for customer-level flags triggered by this appointment. |
| `timeIn` | datetime | No | Technician manual check-in time. |
| `timeOut` | datetime | No | Technician manual check-out time. |
| `checkIn` | datetime | No | Automated check-in timestamp. |
| `checkOut` | datetime | No | Automated check-out timestamp. |
| `latIn` | decimal | No | GPS latitude at check-in. |
| `latOut` | decimal | No | GPS latitude at check-out. |
| `longIn` | decimal | No | GPS longitude at check-in. |
| `longOut` | decimal | No | GPS longitude at check-out. |
| `signature` | string | No | Base64-encoded customer signature image. |
| `techSignature` | string | No | Base64-encoded technician signature image. |
| `windSpeed` | int | No | Wind speed in miles per hour. |
| `windDirection` | string | No | Wind direction: `N`, `NW`, `NE`, `S`, `SW`, `SE`, `W`, `E`. |
| `temperature` | int | No | Temperature in degrees Fahrenheit. |
| `servicedInterior` | int | No | `1` = interior was serviced, `0` = exterior only. |
| `sprayRigID` | int | No | ID of the spray rig used during service. |
| `paymentMethod` | int | No | Payment method collected at the door: `-1` = none, `0` = coupon, `1` = cash, `2` = check, `3` = credit card. |
| `amountCollected` | decimal | No | Dollar amount collected at the door. |
| `checkCollectedNumber` | int | No | Check number if payment was collected by check. |
| `chemicals` | array | No | Array of chemical application records. Each entry should include: `chemicalID`, `amount`, `unit`, `applicationMethod`, `concentratedAmount`, `concentratedUnit`, `dilution`, `squareFoot`, `locationsTreated`, `targetInsects`, `mixRatioNumerator`, `mixRatioNumeratorUnit`, `mixRatioDenominator`, `mixRatioDenominatorUnit`, `activeIngredientRate`, `pestControlCode`. Optionally include `chemicalUseID` to update an existing record. |
| `employeeID` | int | No | Override the employee who owns the appointment record. |
| `completedBy` | int | No | Employee ID of the person marking the appointment as completed. This becomes the session user for the completion workflow. |

### Response

Returns an array of system messages (usually soft errors or warnings) keyed by appointment ID. An empty array indicates a clean completion.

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
