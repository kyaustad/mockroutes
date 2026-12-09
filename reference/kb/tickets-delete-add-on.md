---
title: "Delete Add-On"
slug: "tickets-delete-add-on"
updated: 2026-10-16T22:30:16Z
published: 2026-10-16T22:30:16Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/tickets-delete-add-on"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Delete Add-On

## 13. Delete Add-On

POST
    /api/ticket/deleteAddOn

Removes a single line item from a ticket. The ticket’s subtotal, tax, total, and any associated subscription contract values are recalculated automatically.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `ticketID` | int | Yes | The ticket that contains the line item to remove. |
| `itemID` | int | Yes | Primary key of the line item to delete. Retrieve via `getAddOns`. |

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
  "requestAction": "deleteAddOn",
  "endpoint": "ticket",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```
