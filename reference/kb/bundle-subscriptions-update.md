---
title: "Update"
slug: "bundle-subscriptions-update"
updated: 2026-10-16T22:29:57Z
published: 2026-10-16T22:29:57Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/bundle-subscriptions-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 7. Update

POST
    /api/bundleSubscription/update

Modifies an existing bundle subscription. Pass only the fields you wish to change along with the required `bundleSubscriptionID`. Fields not included in the request are left unchanged.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `bundleSubscriptionID` | int | Yes | Primary key of the bundle subscription to update. Must exist and belong to an office authorized by your API credentials. |
| `serviceBundleTemplateID` | int | No | New template ID for the bundle. Must belong to an authorized office. |
| `parentBundleID` | int | No | New parent bundle ID. Pass `0` to clear the parent (make this a root bundle). When setting a parent, the parent bundle must exist and belong to an authorized office. |
| `isBundleBilling` | int | No | Updated bundle billing mode. Allowed values: `0` or `1`. |

### Business Rules

- The `bundleSubscriptionID` must exist and the underlying subscription must belong to an authorized office.
- If `serviceBundleTemplateID` is provided, the template must exist and belong to an authorized office.
- If `parentBundleID` is provided and greater than zero, the parent bundle must exist and belong to an authorized office.
- A bundle cannot be set as its own parent. Attempting to set `parentBundleID` equal to `bundleSubscriptionID` returns an error.
- If no updatable fields are provided (only `bundleSubscriptionID` is sent), the request succeeds without making any changes.
- The `updatedBy` field is automatically set to the authenticated user's ID.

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
  "requestAction": "update",
  "endpoint": "bundleSubscription",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the bundleSubscriptionID of the affected record
  "propertyName": "result"
}}
```
