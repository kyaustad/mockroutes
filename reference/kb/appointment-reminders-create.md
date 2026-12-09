---
title: "Create"
slug: "appointment-reminders-create"
updated: 2026-10-16T22:29:56Z
published: 2026-10-16T22:29:56Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/appointment-reminders-create"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create

## 6. Create

POST
    /api/appointmentReminder/create

Creates a new appointment reminder record. The `officeID` is automatically set from the authenticated session. If the appointment referenced by `appointmentID` does not belong to the authenticated office, the request is rejected.

**Upsert Behavior**
    The create endpoint uses an INSERT ... ON DUPLICATE KEY UPDATE pattern. If a record with the same primary key already exists, it will be updated instead of creating a duplicate.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `appointmentID` | int | Yes | The appointment this reminder pertains to. Must belong to the authenticated office. |
| `text` | string | Yes | The text content of the SMS reminder message. |
| `dateSent` | datetime | Yes | Timestamp when the SMS reminder was sent (`YYYY-MM-DD HH:MM:SS`). |
| `emailSent` | datetime | Yes | Timestamp when the email reminder was sent (`YYYY-MM-DD HH:MM:SS`). |
| `voiceSent` | datetime | No | Timestamp when the voice call was placed. Defaults to `0000-00-00 00:00:00`. |
| `status` | int | Yes | Delivery/confirmation status. Allowed values: `-1` (do not send), `1` (sent), `6` (confirmed by office), `9` (confirmed via SMS). **Value `0` (not sent) is not allowed.** |
| `response` | string | No | Response text received from the customer. Defaults to empty string. |
| `responseTime` | datetime | No | Timestamp when the response was received. Defaults to `0000-00-00 00:00:00`. |
| `sendTo` | string | No | Phone number the SMS was sent to. Defaults to empty string. |
| `emailAddress` | string | No | Email address the reminder was sent to. Defaults to empty string. |
| `voiceNumber` | string | No | Phone number the voice call was placed to. Defaults to empty string. |

**Ownership Validation**
    The `appointmentID` must reference an appointment that belongs to one of the offices associated with your API credentials. If the appointment belongs to a different office, the request will be rejected with an error.
  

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
  "endpoint": "appointmentReminder",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the reminderID of the affected record
  "propertyName": "result"
}}
```
