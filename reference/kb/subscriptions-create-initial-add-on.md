---
title: "Create Initial Add-On"
slug: "subscriptions-create-initial-add-on"
updated: 2026-10-16T22:30:14Z
published: 2026-10-16T22:30:14Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/subscriptions-create-initial-add-on"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create Initial Add-On

## 10. Create Initial Add-On

POST
    /api/subscription/createInitialAddOn

Adds a new product/service add-on to the initial service ticket of a subscription.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `subscriptionID` | int | Yes | The subscription to add the add-on to. |
| `productID` | int | Yes | Product ID from the products table. |
| `amount` | float | Yes | The charge amount for this add-on. |
| `serviceID` | int | No | Service type ID to associate with the add-on. |
| `quantity` | int | No | Number of items. Defaults to `1`. |
| `taxable` | int | No | `1` = taxable, `0` = not taxable. Defaults to the `serviceTaxable` value on the initial ticket. |
| `creditTo` | int | No | Employee who gets commission credit. Defaults to the subscription's `creditTo`. |
| `description` | string | No | Customer-facing text for the line item. |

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
  "requestAction": "createInitialAddOn",
  "endpoint": "subscription",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the subscriptionID of the affected record
  "propertyName": "result"
}}
```
