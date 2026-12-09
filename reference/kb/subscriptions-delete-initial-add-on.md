---
title: "Delete Initial Add-On"
slug: "subscriptions-delete-initial-add-on"
updated: 2026-10-16T22:30:14Z
published: 2026-10-16T22:30:14Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/subscriptions-delete-initial-add-on"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Delete Initial Add-On

## 12. Delete Initial Add-On

POST
    /api/subscription/deleteInitialAddOn

Removes an add-on from the initial service ticket.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `subscriptionID` | int | Yes | The subscription that owns the add-on. |
| `addOnID` | int | Yes | The add-on item ID to delete. |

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
  "requestAction": "deleteInitialAddOn",
  "endpoint": "subscription",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```
