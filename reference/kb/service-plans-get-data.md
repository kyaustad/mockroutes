---
title: "Get Data"
slug: "service-plans-get-data"
updated: 2026-10-16T22:30:12Z
published: 2026-10-16T22:30:12Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/service-plans-get-data"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get Data

## 5. Get Data

POST
    /api/servicePlan/get

Retrieves full service plan records by their subscription IDs. This endpoint returns all subscription fields plus service plan-specific fields (`nextServicePlanRoundID`, `endBillingDate`, cycle data) and automatically appends the `servicePlanRoundIDs` field containing a comma-separated list of child round subscription IDs.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `subscriptionIDs` | int[] | Yes | Array of subscription IDs to retrieve. Non-numeric values are silently ignored. |
| `includeCancellationReason` | int | No | Send as `1` to include an array of `cancellationNotes` associated with the subscription. |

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
  "requestAction": "get",
  "endpoint": "servicePlan",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "servicePlans": [
    {
      "subscriptionID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "servicePlans"
}}
```

**Data Limit**
    The getData endpoint returns a maximum of 1,000 records per request. Pass subsets of IDs if you need more.
