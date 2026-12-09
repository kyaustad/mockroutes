---
title: "Delete"
slug: "reviews-delete"
updated: 2026-10-16T22:30:10Z
published: 2026-10-16T22:30:10Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/reviews-delete"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Delete

## 9. Delete

POST
    /api/review/delete

Permanently removes a customer feedback record from the `customerFeedback` table.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `feedbackID` | int | Yes | Primary key of the `customerFeedback` record to delete. Must belong to the authenticated office. |

**Irreversible**
    Delete operations cannot be undone. The feedback record is permanently removed from the database. Verify the target record before calling this endpoint.
  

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
  "requestAction": "delete",
  "endpoint": "review",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```
