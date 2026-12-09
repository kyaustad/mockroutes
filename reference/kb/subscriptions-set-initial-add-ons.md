---
title: "Set Initial Add-Ons"
slug: "subscriptions-set-initial-add-ons"
updated: 2026-10-16T22:30:14Z
published: 2026-10-16T22:30:14Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/subscriptions-set-initial-add-ons"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Set Initial Add-Ons

## 13. Set Initial Add-Ons

POST
    /api/subscription/setInitialAddOns

Replaces all existing initial add-ons with the provided array. This is a **bulk overwrite** operation — any add-ons not included in the request will be removed. Each add-on in the array is validated against the same rules as `createInitialAddOn`.

**Destructive Operation**
    This endpoint replaces all existing initial add-ons. To add a single add-on without affecting others, use `createInitialAddOn` instead.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `subscriptionID` | int | Yes | The subscription whose initial add-ons to replace. |
| `addons` | array | No | Array of add-on objects (see `createInitialAddOn` parameters, excluding `subscriptionID`). Defaults to an empty array (removes all add-ons). |

### Response

Returns the updated initial add-ons (with newly assigned IDs) for the subscription.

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
  "requestAction": "setInitialAddOns",
  "endpoint": "subscription",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the subscriptionID of the affected record
  "propertyName": "result"
}}
```
