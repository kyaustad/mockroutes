---
title: "Create"
slug: "reviews-create"
updated: 2026-10-16T22:30:10Z
published: 2026-10-16T22:30:10Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/reviews-create"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create

## 7. Create

POST
    /api/review/create

Creates a new customer feedback record. The review is associated with a specific customer and appointment. Both the customer and appointment must belong to the office associated with the API key.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `appointmentID` | int | Yes | Foreign key to the `appointments` table. The appointment must belong to an office accessible by the API key. |
| `customerID` | int | Yes | Foreign key to the `customers` table. The customer must belong to an office accessible by the API key. |
| `starRating` | int | Yes | Star rating from 1 to 5. Values below 1 are clamped to 1; values above 5 are clamped to 5. |
| `feedback` | string | Yes | Free-text feedback comment from the customer. |
| `time` | datetime | Yes | Timestamp when the feedback was given. Accepts any `strtotime`-compatible format; stored as `YYYY-MM-DD HH:MM:SS`. |

**Ownership Validation**
    Both the `customerID` and `appointmentID` are validated for office ownership before the record is created. If either entity does not belong to the authenticated office, the request will be rejected with an error message.
  **Star Rating Clamping**
    The `starRating` value is automatically clamped to the range 1-5. A value of `0` or negative will be stored as `1`; a value of `6` or higher will be stored as `5`. The `officeID` is automatically set from the authenticated session.
  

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
  "endpoint": "review",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the feedbackID of the affected record
  "propertyName": "result"
}}
```
