---
title: "Update"
slug: "appointment-reminders-update"
updated: 2026-10-16T22:29:56Z
published: 2026-10-16T22:29:56Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/appointment-reminders-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 7. Update

POST
    /api/appointmentReminder/update

Modifies an existing appointment reminder. Pass the `reminderID` along with only the fields you wish to change. All parameters (except `reminderID`) are optional for updates.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `reminderID` | int | Yes | Primary key of the reminder record to update. Must belong to the authenticated office. |
| `appointmentID` | int | No | Update the associated appointment. |
| `text` | string | No | Update the SMS reminder text. |
| `dateSent` | datetime | No | Update the SMS sent timestamp. |
| `emailSent` | datetime | No | Update the email sent timestamp. |
| `voiceSent` | datetime | No | Update the voice call sent timestamp. |
| `status` | int | No | Update the status. Allowed values: `-1`, `1`, `6`, `9`. |
| `response` | string | No | Update the customer response text. |
| `responseTime` | datetime | No | Update the response received timestamp. |
| `sendTo` | string | No | Update the SMS phone number. |
| `emailAddress` | string | No | Update the email address. |
| `voiceNumber` | string | No | Update the voice call phone number. |

**Ownership Validation**
    The `reminderID` must reference a reminder that belongs to one of the offices associated with your API credentials. Attempting to update a reminder from a different office will result in an error.
  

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
  "endpoint": "appointmentReminder",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the reminderID of the affected record
  "propertyName": "result"
}}
```
