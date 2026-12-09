---
title: "Get"
slug: "bundle-subscriptions-get"
updated: 2026-10-16T22:29:57Z
published: 2026-10-16T22:29:57Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/bundle-subscriptions-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/bundleSubscription/get

Retrieves full bundle subscription records for the given IDs. Returns the fields described in [Data Model](/apidocs/bundle-subscriptions-get#data-model). Results are limited to 1,000 records per request and ordered by `bundleSubscriptionID ASC`.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `bundleSubscriptionIDs` | int[] | Yes | Array of bundle subscription IDs to retrieve. Records must belong to an office authorized by your API credentials. |

**Prefer Search with includeData**
    For most use-cases, pass `includeData=1` on [Search](/apidocs/bundle-subscriptions-get#search) to retrieve full records in the same call as the ID lookup. Use `get` directly when you already have a known set of `bundleSubscriptionID`s from a prior search or another endpoint's response.
  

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
  "endpoint": "bundleSubscription",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "bundleSubscriptions": [
    {
      "bundleSubscriptionID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "bundleSubscriptions"
}
```
