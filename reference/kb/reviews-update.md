---
title: "Update"
slug: "reviews-update"
updated: 2026-10-16T22:30:10Z
published: 2026-10-16T22:30:10Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/reviews-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 8. Update

POST
    /api/review/update

Modifies an existing customer feedback record. Pass only the fields you wish to change along with the required `feedbackID`. Supports piecewise updates — you do not need to include all fields.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `feedbackID` | int | Yes | Primary key of the `customerFeedback` record to update. Must belong to the authenticated office. |
| `appointmentID` | int | No | Updated appointment association. If provided, the appointment must belong to the authenticated office. |
| `customerID` | int | No | Updated customer association. If provided, the customer must belong to the authenticated office. |
| `starRating` | int | No | Updated star rating (1-5). Values are clamped to the valid range. |
| `feedback` | string | No | Updated feedback text. |
| `time` | datetime | No | Updated feedback timestamp. |

**Ownership Validation**
    The `feedbackID` is always validated for office ownership. If you also change the `customerID` or `appointmentID`, those entities are independently validated as well.
  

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
  "endpoint": "review",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the feedbackID of the affected record
  "propertyName": "result"
}}
```
