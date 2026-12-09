---
title: "Get Initial Add-Ons"
slug: "subscriptions-get-initial-add-ons"
updated: 2026-10-16T22:30:14Z
published: 2026-10-16T22:30:14Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/subscriptions-get-initial-add-ons"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get Initial Add-Ons

## 9. Get Initial Add-Ons

POST
    /api/subscription/getInitialAddOns

Retrieves all add-on items associated with the initial service ticket for a subscription. These are one-time products or services bundled with the first visit.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `subscriptionID` | int | Yes | The subscription whose initial add-ons to retrieve. |

### Response Fields

| Field | Type | Description |
| --- | --- | --- |
| `addOnID` | int | Primary key of the add-on item (maps to `ticketItems.itemID`). |
| `subscriptionID` | int | The parent subscription ID. |
| `productID` | int | Product ID from the products table. |
| `amount` | float | Charge amount for this add-on. |
| `description` | string | Customer-facing description of the product. |
| `quantity` | int | Number of items. |
| `taxable` | int | `1` = taxable, `0` = not taxable. |
| `creditTo` | int | Employee ID credited for selling this add-on. |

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
  "requestAction": "getInitialAddOns",
  "endpoint": "subscription",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the subscriptionID of the affected record
  "propertyName": "result"
}}
```
