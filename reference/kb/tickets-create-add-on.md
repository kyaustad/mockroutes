---
title: "Create Add-On"
slug: "tickets-create-add-on"
updated: 2026-10-16T22:30:16Z
published: 2026-10-16T22:30:16Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/tickets-create-add-on"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create Add-On

## 10. Create Add-On

POST
    /api/ticket/createAddOn

Adds a new line item to an existing ticket. The ticket’s subtotal, tax, and total are recalculated automatically. If the ticket is associated with a subscription, the subscription’s contract values are also updated.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `ticketID` | int | Yes | The ticket to add the line item to. |
| `amount` | number | Yes | Per-unit charge amount in USD. Use a negative value for discounts or credits. |
| `taxable` | int | Yes | `1` = taxable, `0` = not taxable. Items with negative amounts cannot be marked as taxable. |
| `description` | string | No | Customer-facing description of the line item. Defaults to empty string. |
| `quantity` | int | No | Number of units. Defaults to `1`. |
| `productID` | int | No | Link this line item to a product from the `products` table. Defaults to `0` (no product). |
| `serviceID` | int | No | Link this line item to a service type from the `serviceTypes` table. Defaults to `0`. |
| `creditTo` | int | No | Employee ID to receive commission credit. Defaults to `0` (no specific credit). |
| `unitID` | int | No | Unit ID for multi-unit customer accounts. Only applicable when the customer has multiple service units. |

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
  "requestAction": "createAddOn",
  "endpoint": "ticket",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the ticketID of the affected record
  "propertyName": "result"
}}
```
