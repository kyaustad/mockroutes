---
title: "Get Data"
slug: "subscriptions-get-data"
updated: 2026-10-16T22:30:14Z
published: 2026-10-16T22:30:14Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/subscriptions-get-data"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get Data

## 5. Get Data

POST
    /api/subscription/get

Retrieves full subscription records by ID. Returns up to 1,000 records per request. Automatically includes the recurring ticket template and initial add-ons for each subscription.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `subscriptionIDs` | int[] | Yes | Array of subscription IDs to retrieve. |
| `includeInitialAppointments` | int | No | Set to `1` to include the full initial appointment object nested inside each subscription record. |
| `includeCancellationReason` | int | No | Set to `1` to include an array of `cancellationNotes` objects associated with each subscription. |
| `includeCustomSchedule` | int | No | Set to `1` to include the custom schedule array for subscriptions with `frequency = CUSTOM`. Each entry contains `month` and `day` fields. |
| `dataLink` | int | No | Set to `1` to include data link information for this subscription. |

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
  "endpoint": "subscription",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the subscriptionID of the affected record
  "propertyName": "result"
}}
```
