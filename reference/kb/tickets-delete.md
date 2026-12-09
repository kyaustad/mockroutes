---
title: "Delete"
slug: "tickets-delete"
updated: 2026-10-16T22:30:16Z
published: 2026-10-16T22:30:16Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/tickets-delete"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Delete

## 8. Delete

POST
    /api/ticket/delete

Permanently removes a ticket and recalculates the customer’s billing summary (outstanding balance and A/R aging). If the ticket’s `billToAccountID` differs from the `customerID`, both the customer and the billing account balances are recalculated.

**Irreversible**
    Delete operations cannot be undone. Verify the target ticket before calling this endpoint. Consider setting `status = 0` (inactive) instead of deleting if you need to preserve historical records for auditing.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `ticketID` | int | Yes | Primary key of the ticket to delete. Must belong to the current office. |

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
  "endpoint": "ticket",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```
