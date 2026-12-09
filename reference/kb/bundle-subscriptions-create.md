---
title: "Create"
slug: "bundle-subscriptions-create"
updated: 2026-10-16T22:29:57Z
published: 2026-10-16T22:29:57Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/bundle-subscriptions-create"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create

## 6. Create

POST
    /api/bundleSubscription/create

Creates a new bundle subscription linking a subscription to a bundle template. Returns the newly created `bundleSubscriptionID`.

**One Bundle per Subscription**
    A subscription can only belong to one bundle at a time. Attempting to create a bundle subscription for a subscription that is already associated with a bundle will return an error.
  

### Request Parameters

| Parameter | Type | Required | Default | Description |
| --- | --- | --- | --- | --- |
| `subscriptionID` | int | Yes | -- | Subscription ID to associate with the bundle. Must belong to an office authorized by your API credentials. |
| `serviceBundleTemplateID` | int | Yes | -- | Template ID for the bundle. Must belong to an office authorized by your API credentials. |
| `parentBundleID` | int | No | `null` | Parent bundle ID to create a child bundle entry. Omit or set to `null`/`0` for root bundles. When provided, the parent must exist and belong to an authorized office. |
| `isBundleBilling` | int | No | `0` | Bundle billing enabled. Allowed values: `0` (per-service billing) or `1` (consolidated bundle billing). |

### Business Rules

- The `subscriptionID` must belong to an office within your API credentials' authorized office set.
- The `serviceBundleTemplateID` must exist and belong to an authorized office.
- If `parentBundleID` is provided and greater than zero, the parent bundle must exist and belong to an authorized office.
- The subscription must not already be associated with another bundle. If it is, the request is rejected with an error identifying the existing bundle.
- The `createdBy` and `updatedBy` fields are automatically set to the authenticated user's ID.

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
  "requestAction": "create",
  "endpoint": "bundleSubscription",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the bundleSubscriptionID of the affected record
  "propertyName": "result"
}}
```
