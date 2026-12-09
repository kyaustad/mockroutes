---
title: "Appointment Reminders"
slug: "appointment-reminders"
updated: 2026-10-16T22:28:42Z
published: 2026-10-16T22:28:42Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/appointment-reminders"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Appointment Reminders

FR
    FieldRoutes

# Appointment Reminders API Reference

Search, retrieve, create, and update appointment reminder records for SMS, email, and voice notifications.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Appointment Reminders API manages reminder records associated with scheduled appointments. Each reminder tracks the delivery of SMS text messages, emails, and voice calls sent to customers ahead of their service appointments, along with any customer responses and confirmation status.

Common use-cases include:

- Searching for all reminders associated with a specific appointment to check delivery and confirmation status.
- Creating reminder records when sending notifications through an external communication platform.
- Updating a reminder's status to reflect customer confirmation received via a third-party system.
- Querying reminders by date range to generate delivery reports and track response rates.

**Tip**
    Use the `includeData=1` parameter on `/search` to retrieve full reminder records in a single request, avoiding additional `/get` calls. Results are limited to 1,000 rows when `includeData` is enabled.
  **Office Scope**
    All queries are scoped to the offices associated with your API credentials. You cannot access reminder records belonging to other offices. The `officeID` is automatically set from your session when creating reminders.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/appointmentReminder/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/appointmentReminder/search HTTP/1.1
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

The following fields are returned in full Appointment Reminder records. The underlying database table is `appointmentReminders` (aliased as `ar`).

| Field | Type | Description |
| --- | --- | --- |
| `reminderID` | int | Unique primary key identifying the appointment reminder. |
| `officeID` | int | The FieldRoutes office that owns this reminder record. This is the owning office; it is not used as a deleted-customer or global marker. |
| `appointmentID` | int | The appointment this reminder pertains to. References the `appointments` table. |
| `text` | string | The text content of the SMS reminder message. |
| `dateSent` | datetime | Timestamp when the SMS text reminder was sent (`YYYY-MM-DD HH:MM:SS`). |
| `emailSent` | datetime | Timestamp when the email reminder was sent (`YYYY-MM-DD HH:MM:SS`). |
| `voiceSent` | datetime | Timestamp when the voice reminder call was placed (`YYYY-MM-DD HH:MM:SS`). |
| `status` | int | Delivery/confirmation status. `-1` = do not send, `0` = not sent, `1` = sent, `9` = confirmed via SMS. |
| `response` | string | The text of any response received from the customer. |
| `responseTime` | datetime | Timestamp when the customer's response was received (`YYYY-MM-DD HH:MM:SS`). |
| `sendTo` | string | Phone number the SMS reminder was sent to. |
| `emailAddress` | string | Email address the email reminder was sent to. |
| `voiceNumber` | string | Phone number the voice reminder was placed to. |
| `dateUpdated` | datetime | Timestamp of the last update to this reminder record (`YYYY-MM-DD HH:MM:SS`). |

### Status Values Reference

| Value | Label | Description |
| --- | --- | --- |
| `-1` | Do Not Send | The reminder is marked to not be sent to the customer. |
| `0` | Not Sent | The reminder has been created but not yet delivered. **Not allowed when creating via API.** |
| `1` | Sent | The reminder has been successfully delivered. |
| `6` | Confirmed by Office | The appointment was confirmed by an office staff member. |
| `9` | Confirmed via SMS | The customer confirmed the appointment by responding to the SMS reminder. |

## 8. Error Handling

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
  "requestAction": "update",
  "endpoint": "appointmentReminder",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the reminderID of the affected record
  "propertyName": "result"
}}
```

Business-logic rejections (e.g. ownership validation failures) return HTTP `200` with `success: false` and a descriptive message. Always check the `success` flag, not only the HTTP status.

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access the Appointment Reminders endpoint. |
| `400` | A required parameter is missing, has an invalid type, or an invalid value (e.g. `status=0` on create, non-numeric ID). |
| `404` | No reminder found for the supplied `reminderID`. |
| `200` + `success:false` | Business rule violation — see the `error` or `message` field for details. |
| `500` | Internal server error — contact FieldRoutes support. |

### Common Validation Errors

| Condition | Message |
| --- | --- |
| Appointment does not belong to authenticated office | "Appointment {id} does not belong to office {officeID}." |
| Reminder does not belong to authenticated office | "Reminder {id} does not belong to office {officeID}." |
| Status value `0` used on create | "status is not an allowed value. Allowed values: -1, 1, 6, 9" |
| Missing required parameter | "{parameterName} is required." |
| Invalid type for parameter | "{parameterName} must be of type {expectedType}." |

## 9. Full Examples

### Example 1: Search Reminders for an Appointment

```
## Request
POST /api/appointmentReminder/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "appointmentID": 5001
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
  "endpoint": "appointmentReminder",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "appointmentReminderIDs": [101, 102],
  "propertyName": "appointmentReminderIDs"
}}
```

### Example 2: Search with Full Data

```
## Request
POST /api/appointmentReminder/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "appointmentID": 5001,
  "status": 9,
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
  "endpoint": "appointmentReminder",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "appointmentReminderIDs": [101, 102],
  "propertyName": "appointmentReminderIDs"
}}
```

### Example 3: Get Reminder by ID

```
## Request
POST /api/appointmentReminder/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "reminderIDs": [101]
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
  "endpoint": "appointmentReminder",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "appointmentReminders": [
    {
      "reminderID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "appointmentReminders"
}}
```

### Example 4: Create a New Reminder

```
## Request
POST /api/appointmentReminder/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "appointmentID": 5002,
  "text": "Reminder: Your lawn treatment is scheduled for Friday at 2 PM.",
  "dateSent": "2026-04-06 09:00:00",
  "emailSent": "2026-04-06 09:00:05",
  "status": 1,
  "sendTo": 5559876543,
  "emailAddress": "john.doe@example.com"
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
  "endpoint": "appointmentReminder",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the reminderID of the affected record
  "propertyName": "result"
}}
```

### Example 5: Update Reminder Status to Confirmed

```
## Request
POST /api/appointmentReminder/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "reminderID": 201,
  "status": 9,
  "response": "C",
  "responseTime": "2026-04-06 10:15:00"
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
  "endpoint": "appointmentReminder",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the reminderID of the affected record
  "propertyName": "result"
}}
```

### Example 6: Mark Reminder as Do Not Send

```
## Request
POST /api/appointmentReminder/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "reminderID": 202,
  "status": -1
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
  "endpoint": "appointmentReminder",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the reminderID of the affected record
  "propertyName": "result"
}}
```
