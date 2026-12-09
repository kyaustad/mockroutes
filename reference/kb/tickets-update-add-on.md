---
title: "Update Add-On"
slug: "tickets-update-add-on"
updated: 2026-10-16T22:30:16Z
published: 2026-10-16T22:30:16Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/tickets-update-add-on"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update Add-On

## 11. Update Add-On

POST
    /api/ticket/updateAddOn

Modifies an existing line item on a ticket. Pass only the fields you wish to change along with the required `ticketID` and `itemID`. The ticket’s totals and associated subscription contract values are recalculated automatically.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `ticketID` | int | Yes | The ticket that contains the line item. |
| `itemID` | int | Yes | Primary key of the line item to update. |
| `amount` | number | No | Updated per-unit charge amount. |
| `taxable` | int | No | Update taxability: `1` = taxable, `0` = not taxable. |
| `description` | string | No | Updated customer-facing description. |
| `quantity` | int | No | Updated quantity. |
| `productID` | int | No | Change the linked product. |
| `serviceID` | int | No | Change the linked service type. |
| `creditTo` | int | No | Change the credited employee. |
| `unitID` | int | No | Change the unit assignment. |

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
  "requestAction": "updateAddOn",
  "endpoint": "ticket",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the ticketID of the affected record
  "propertyName": "result"
}}
```
