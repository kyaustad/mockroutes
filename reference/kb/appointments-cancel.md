---
title: "Cancel"
slug: "appointments-cancel"
updated: 2026-10-16T22:29:57Z
published: 2026-10-16T22:29:57Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/appointments-cancel"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Cancel

## 8. Cancel

POST
    /api/appointment/cancel

Cancels an existing appointment. This is the preferred way to cancel (rather than setting `status=-1` on `/update`) because it allows you to supply a cancellation reason and a specific employee.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `appointmentID` | int | Yes | The appointment to cancel. Must belong to the authenticated office. |
| `cancelReason` | string | No | Free-text reason for the cancellation. Stored for reporting and audit purposes. |
| `cancelledBy` | int | No | Employee ID of the person cancelling the appointment. Must belong to the authenticated office. If provided, the `cancelledBy` field on the cancellation record is updated. |

**Irreversible**
    Cancelling an appointment sets its status to `-1` and creates a cancellation record. This action cannot be undone through the API.
  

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
  "requestAction": "cancel",
  "endpoint": "appointment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the appointmentID of the affected record
  "propertyName": "result"
}}
```
