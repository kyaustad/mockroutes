---
title: "Set Add-Ons"
slug: "tickets-set-add-ons"
updated: 2026-10-16T22:30:16Z
published: 2026-10-16T22:30:16Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/tickets-set-add-ons"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Set Add-Ons

## 12. Set Add-Ons

POST
    /api/ticket/setAddOns

Performs a full replacement of all line items on a ticket. All existing add-ons are deleted and replaced with the provided array. This is a destructive operation on line items — any add-on not included in the request will be permanently removed.

**Full Replacement**
    This endpoint deletes all existing add-ons before creating the new ones. Always include every add-on you wish to retain. To clear all add-ons, send an empty array.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `ticketID` | int | Yes | The ticket whose add-ons will be replaced. |
| `addons` | array | No | Array of add-on objects. Each object uses the [createAddOn](/apidocs/tickets-set-add-ons#createaddon) parameter structure (excluding `ticketID`, which is taken from the top-level parameter). Defaults to an empty array (removes all add-ons). |

### Response

Returns the result of the underlying ticket update, confirming the add-ons have been replaced.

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
  "requestAction": "setAddOns",
  "endpoint": "ticket",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the ticketID of the affected record
  "propertyName": "result"
}}
```
