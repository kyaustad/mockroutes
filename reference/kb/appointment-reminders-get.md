---
title: "Get"
slug: "appointment-reminders-get"
updated: 2026-10-16T22:29:56Z
published: 2026-10-16T22:29:56Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/appointment-reminders-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/appointmentReminder/get

Retrieves one or more reminder records by ID. Returns full record data for each requested reminder that belongs to the authenticated office(s).

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `reminderIDs` | array<int> | Yes | One or more reminder IDs to retrieve. |
| `appointmentReminderIDs` | array<int> | No | Alias of `reminderIDs`. If `reminderIDs` is not provided but `appointmentReminderIDs` is, it will be used instead. |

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
  "requestAction": "get",
  "endpoint": "appointmentReminder",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "appointmentReminders": [
    {
      "reminderID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "appointmentReminders"
}}
```
