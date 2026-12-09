---
title: "Update Initial Add-On"
slug: "subscriptions-update-initial-add-on"
updated: 2026-10-16T22:30:14Z
published: 2026-10-16T22:30:14Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/subscriptions-update-initial-add-on"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update Initial Add-On

## 11. Update Initial Add-On

POST
    /api/subscription/updateInitialAddOn

Updates an existing add-on on the initial service ticket. Accepts the same parameters as `createInitialAddOn` plus the required `addOnID`.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `subscriptionID` | int | Yes | The subscription that owns the add-on. |
| `addOnID` | int | Yes | The add-on item ID to update. Retrieve via `getInitialAddOns`. |
| All other parameters from createInitialAddOn are accepted as optional fields. |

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
  "requestAction": "updateInitialAddOn",
  "endpoint": "subscription",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the subscriptionID of the affected record
  "propertyName": "result"
}}
```
