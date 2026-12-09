---
title: "Search / List"
slug: "appointment-reminders-search-list"
updated: 2026-10-16T22:29:56Z
published: 2026-10-16T22:29:56Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/appointment-reminders-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/appointmentReminder/search

Returns a list of reminder IDs (and optionally full records) matching the supplied filters. All filters are combined with AND logic. Results are ordered by `reminderID ASC` and limited to 50,000 IDs.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `reminderID` | int | No | Filter by a specific reminder ID (primary key). |
| `reminderIDs` | array<int> | No | Filter by multiple reminder IDs. Alias of `reminderID`. |
| `appointmentReminderIDs` | array<int> | No | Filter by multiple reminder IDs. Alias of `reminderID`. |
| `officeIDs` | array<int> | No | Filter to reminders belonging to specific offices. Defaults to offices associated with your API credentials. |
| `appointmentID` | int | No | Filter to reminders for a specific appointment. |
| `text` | string | No | Filter by reminder text content (exact match). |
| `dateSent` | datetime | No | Filter by the time the SMS reminder was sent. |
| `emailSent` | datetime | No | Filter by the time the email reminder was sent. |
| `voiceSent` | datetime | No | Filter by the time the voice reminder was sent. |
| `status` | int | No | Filter by status: `-1` = do not send, `0` = not sent, `1` = sent, `9` = confirmed. |
| `response` | string | No | Filter by customer response text (exact match). |
| `responseTime` | datetime | No | Filter by the time the customer response was received. |
| `sendTo` | string | No | Filter by the SMS phone number. |
| `emailAddress` | string | No | Filter by the email address the reminder was sent to. |
| `voiceNumber` | string | No | Filter by the voice call phone number. |
| `dateUpdated` | datetime | No | Filter by last update timestamp. |
| `includeData` | bool | No | If `1`, return full records in addition to IDs. **Limited to 1,000 rows per request.** |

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
  "requestAction": "search",
  "endpoint": "appointmentReminder",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "appointmentReminderIDs": [101, 102],
  "propertyName": "appointmentReminderIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "appointmentReminderIDsNoDataExported": [],
  "appointmentReminders": [
    {
      "reminderID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "appointmentReminders"
}
```
