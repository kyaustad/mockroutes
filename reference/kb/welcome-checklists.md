---
title: "Welcome Checklists"
slug: "welcome-checklists"
updated: 2026-10-16T22:29:53Z
published: 2026-10-16T22:29:53Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/welcome-checklists"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Welcome Checklists

FR
    FieldRoutes

# Welcome Checklists API Reference

Retrieve Welcome Checklist completion records captured during a customer's initial appointment / welcome call.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Welcome Checklists API provides **read-only** access to the Welcome Checklist — a form completed by office staff during a customer's welcome call or initial appointment to confirm household details, service expectations, and agreement terms. Each record is keyed by `appointmentID` (one checklist per initial appointment) and tracks its own completion percentage independently of the appointment's other statuses.

Common use-cases include:

- Auditing whether the welcome call/checklist was completed for a batch of initial appointments.
- Pulling household environment details (pets, children, garden, etc.) captured during onboarding for CRM or reporting purposes.
- Syncing checklist completion state to an external quality-assurance or coaching tool.

**Tip**
    The [`appointments-api`](/apidocs/appointments-api) endpoint also exposes a rolled-up `welcomeChecklistCompletion` and `welcomeCallStatus` field on each appointment. Use this endpoint when you need the full checklist detail (individual checkboxes, notes, environment flags) rather than just the completion percentage.**Read-Only Endpoint**
    This endpoint currently supports `search` and `get` only. There is no `create`, `update`, or `delete` action — Welcome Checklists are created and edited through the FieldRoutes UI during the welcome call workflow.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/welcomeChecklist/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/welcomeChecklist/search HTTP/1.1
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

The following fields are returned in full Welcome Checklist records.

| Field | Type | Description |
| --- | --- | --- |
| `appointmentID` | int | Primary key — links to the appointment this checklist was completed on. |
| `customerID` | int | Customer this checklist belongs to. |
| `officeID` | int | Office this checklist belongs to. |
| `employeeID` | int | Employee who completed the checklist. |
| `completionPercent` | int | Percentage of checklist items completed (`0`–`100`). |
| `timeCompleted` | datetime | Datetime the checklist reached 100% completion. |
| `dateUpdated` | datetime | Datetime this record was last modified. `NULL` for records predating this field's introduction. |
| `notes` | string | Internal notes. |
| `notesOnInvoice` | string | Notes printed on the invoice. |
| `spokeWith` | string | Name of the person spoken with during the checklist. |
| `hasBabies` | int | Customer environment: babies present. |
| `hasPets` | int | Customer environment: pets present. |
| `hasGarden` | int | Customer environment: garden present. |
| `hasBirds` | int | Customer environment: birds present. |
| `hasFish` | int | Customer environment: fish present. |
| `hasPond` | int | Customer environment: pond present. |
| `followAlong` | int | Checkbox: customer followed along during service. |
| `checkName` | int | Checkbox: customer name verified. |
| `checkAddress` | int | Checkbox: service address verified. |
| `checkEmail` | int | Checkbox: email address verified. |
| `checkPhone` | int | Checkbox: phone number verified. |
| `confirmInitialPrice` | int | Checkbox: initial service price confirmed with customer. |
| `reviewServiceSchedule` | int | Checkbox: service schedule reviewed with customer. |
| `confirmFollowUp` | int | Checkbox: follow-up appointment confirmed. |
| `explainIncreasedActivity` | int | Checkbox: increased pest activity after treatment explained. |
| `reviewPaymentOptions` | int | Checkbox: payment options reviewed. |
| `explainNormalPrice` | int | Checkbox: normal recurring price explained. |
| `areMoving` | int | Checkbox: customer indicated they are moving. |
| `explain30DayNotice` | int | Checkbox: 30-day cancellation notice explained. |
| `explainExterior` | int | Checkbox: exterior-only service explained. |
| `explainReferral` | int | Checkbox: referral program explained. |
| `customerComments` | int | Checkbox: customer comments recorded. |
| `thankCustomer` | int | Checkbox: customer thanked. |
| `confirmAgreement` | int | Checkbox: service agreement confirmed. |
| `reviewCalendar` | int | Checkbox: upcoming service calendar reviewed. |
| `specialNotes` | int | Checkbox: special notes recorded. |
| `scheduleTermite` | int | Checkbox: termite inspection scheduled. |
| `confirmSqft` | int | Checkbox: square footage confirmed. |
| `ongoingService` | int | Checkbox: ongoing service agreement confirmed. |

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
  "endpoint": "welcomeChecklist",
  "success": false,
  "processingTime": "12 milliseconds",
  "errorMessage": "INVALID REQUEST!! badAction"
}}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value. |
| `404` | Record not found for the supplied identifier. |
| `500` | Internal server error — contact FieldRoutes support. |

## 7. Full Examples

### Example 1: Search checklists updated in a date range

```
## Request
POST /api/welcomeChecklist/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "dateUpdatedStart": "2026-06-01 00:00:00",
  "dateUpdatedEnd": "2026-06-30 23:59:59",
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
  "endpoint": "welcomeChecklist",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "appointmentIDs": [5001, 5002],
  "appointmentIDsNoDataExported": [],
  "welcomeChecklists": [
    {
      "appointmentID": "5001",
      "customerID": "500",
      "officeID": "1",
      "employeeID": "42",
      "completionPercent": "100",
      "timeCompleted": "2026-06-14 15:22:10",
      "dateUpdated": "2026-06-14 15:22:10",
      /* ... remaining checkbox fields per data model ... */
    }
  ],
  "propertyName": "appointmentIDs",
  "propertyNameData": "welcomeChecklists"
}}
```

### Example 2: Search by customer

```
## Request
POST /api/welcomeChecklist/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "customerIDs": [500, 501]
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
  "endpoint": "welcomeChecklist",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "appointmentIDs": [5001, 5002],
  "propertyName": "appointmentIDs"
}}
```

### Example 3: Get specific checklists

```
## Request
POST /api/welcomeChecklist/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "appointmentIDs": [5001, 5002]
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
  "endpoint": "welcomeChecklist",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "welcomeChecklists": [
    {
      "appointmentID": "5001",
      /* ... full record ... */
    }
  ],
  "propertyName": "welcomeChecklists"
}}
```
