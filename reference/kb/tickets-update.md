---
title: "Update"
slug: "tickets-update"
updated: 2026-10-16T22:30:16Z
published: 2026-10-16T22:30:16Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/tickets-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 7. Update

POST
    /api/ticket/update

Modifies an existing ticket. Pass only the fields you wish to change along with the required `ticketID`. Fields not included in the request retain their current values.

**Add-On Replacement**
    If you include an `addons` array in the update request, a **full replacement** (set operation) is performed: all existing add-ons are removed and replaced with the add-ons you provide. Always include all add-ons you wish to retain. If `addons` is omitted, existing line items are preserved.
  **Template Tickets**
    When updating a ticket template (`status = -1`), the system automatically routes the update through the appropriate subscription editing logic. Recurring templates (`templateType = R`) with a `SERVICE_TYPE` template type use the recurring ticket editor; initial templates (`templateType = I`) use the initial ticket editor.
  **Contract Value Recalculation**
    Updates that go through the recurring or initial template editor paths automatically recalculate the parent subscription’s `contractValue` and refresh any linked convenience payment plan’s `nextChargeAmount`. Recurring templates (`templateType = R`) on bundle, service plan, and round subscriptions are saved directly, and the update also refreshes the subscription’s `recurringCharge` and `contractValue` from the new template prices. Updates to non-template tickets do not trigger this recalculation.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `ticketID` | int | Yes | Primary key of the ticket to update. Must belong to the current office. |
| `customerID` | int | No | Change the owning customer. Must be a valid customer in the current office. |
| `serviceID` | int | No | Change the service type. Must belong to the current office. |
| `date` | date | No | Update the invoice date. Must be after the office’s monthly close date. |
| `serviceCharge` | number | No | Update the base service charge amount in USD. |
| `subscriptionID` | int | No | Change the associated subscription. |
| `billToAccountID` | int | No | Change the billing account. |
| `serviceTaxable` | int | No | `1` = taxable, `0` = not taxable. |
| `additionalNotes` | string | No | Update invoice notes. |
| `status` | int | No | Change ticket status. `1` = active, `0` = inactive, `-1` = template. |
| `templateType` | string | No | Change template classification: `R`, `I`, or `NA`. |
| `productionValue` | number | No | Update the production value for reporting. A value greater than `0` is saved as a custom production value (`isCustomProduction = 1`), unless it matches the amount the system would calculate for the subscription. `0` or `-1` switches back to the system-calculated value. If omitted, the current value and its `isCustomProduction` flag are kept. Must be numeric. |
| `addons` | array | No | Replacement array of add-on objects. If provided, performs a full `setAddOns` operation — existing add-ons are deleted and replaced with this array. Omit to leave add-ons unchanged. |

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
  "endpoint": "ticket",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```
