---
title: "Opt Out"
slug: "service-plan-rounds-opt-out"
updated: 2026-10-16T22:30:12Z
published: 2026-10-16T22:30:12Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/service-plan-rounds-opt-out"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Opt Out

## 7. Opt Out

POST
    /api/servicePlanRound/optOut

Opts a customer out of (or back into) a specific service plan round. Opting out sets the round as omitted and **cancels any scheduled appointment** for that round.

**Important**
    Opting out of a service plan round will also cancel the scheduled appointment associated with that round. This action should be communicated to the customer.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `subscriptionID` | int | Yes | The subscription ID of the service plan round. |
| `status` | int | Yes | `1` = Opt Out (omit the round), `0` = Opt In (re-enable the round). |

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
  "requestAction": "optOut",
  "endpoint": "servicePlanRound",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the subscriptionID of the affected record
  "propertyName": "result"
}}
```
