---
title: "Bundle Subscriptions"
slug: "bundle-subscriptions"
updated: 2026-10-16T22:28:46Z
published: 2026-10-16T22:28:46Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/bundle-subscriptions"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Bundle Subscriptions

FR
    FieldRoutes

# Bundle Subscriptions API Reference

Search, create, update, and delete bundle subscription links between subscriptions and bundle templates.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Endpoint:** /api/bundleSubscription/***Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The **Bundle Subscriptions** endpoint manages the link records (`serviceBundleSubscriptions`) that associate a service subscription with a bundle template. Each bundle subscription record binds a `subscriptionID` to a `serviceBundleTemplateID`, optionally referencing a parent bundle to form hierarchical (parent/child) bundle structures.

This endpoint is distinct from the higher-level `/api/serviceBundle/*` endpoint. While `serviceBundle` manages full bundle lifecycle (creating root subscriptions with child services, billing, and discounts), the `bundleSubscription` endpoint operates directly on the underlying `serviceBundleSubscriptions` table rows.

Common use-cases include:

- Linking an existing subscription to a bundle template to enroll it in a bundle.
- Querying which subscriptions belong to a specific bundle template.
- Establishing parent-child relationships between bundle subscriptions.
- Toggling bundle billing mode on individual bundle subscription records.

**Tip**
    Use the `includeData=1` parameter on search requests to retrieve full records (including template name, customer ID, and subscription status) in a single round-trip rather than making separate get calls for each ID.
  **Feature Flag**
    Service bundles must be enabled for your account. Requests to bundle endpoints when the feature is disabled will return an empty result or a `403` error.
  **Deleted Customers and Negative `officeID`**
    When a customer is deleted, FieldRoutes soft-deletes the customer and its related records by negating their `officeID` (for example, office `5` becomes `-5`). A negative `officeID` therefore indicates the record belongs to a deleted customer; such records are excluded from normal office-scoped queries.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/bundleSubscription/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/bundleSubscription/search HTTP/1.1
Host: mycompany.fieldroutes.com
Content-Type: application/json

{
  "authenticationToken": "YOUR_AUTH_TOKEN",
  "authenticationKey": "YOUR_AUTH_KEY",
  ...
}
```

**Security Note**
    Never expose your API credentials in client-side code or public repositories. Rotate keys immediately if they are compromised.
  

## 3. Data Model

The following fields are returned in full Bundle Subscription records when `includeData=1` is passed on search requests. The data is assembled by joining `serviceBundleSubscriptions` (alias `sbs`), `serviceSubscriptions` (alias `ss`), and `serviceBundleTemplates` (alias `sbt`).

| Field | Type | Description |
| --- | --- | --- |
| `bundleSubscriptionID` | int | Unique ID for the bundle subscription (primary key of `serviceBundleSubscriptions`). |
| `serviceBundleTemplateID` | int | Template ID for the bundle this subscription is linked to. |
| `subscriptionID` | int | Subscription ID associated with the bundle. |
| `parentBundleID` | int | Parent bundle ID. `null` for root bundles; set to the parent's `bundleSubscriptionID` for child entries. |
| `isBundleBilling` | int | Bundle billing enabled: `1` = consolidated billing at bundle level, `0` = per-service billing. |
| `dateCreated` | datetime | ISO 8601 timestamp when the bundle subscription was created. |
| `createdBy` | int | Employee ID who created this bundle subscription. |
| `dateUpdated` | datetime | ISO 8601 timestamp of the last update. |
| `updatedBy` | int | Employee ID who last updated this bundle subscription. |
| `templateName` | string | Display name of the bundle template (from `serviceBundleTemplates.name`). |
| `isRemoveServicesEnabled` | int | Whether removing services is enabled for this bundle (inherited from template). `1` = yes, `0` = no. |
| `isAdditionalServicesEnabled` | int | Whether additional services can be added to this bundle (inherited from template). `1` = yes, `0` = no. |
| `isSignatureRequired` | int | Whether a customer signature is required (inherited from template). `1` = yes, `0` = no. |
| `customerID` | int | Customer ID who owns this bundle subscription (from `serviceSubscriptions`). |
| `officeID` | int | Office ID this bundle subscription belongs to (from `serviceSubscriptions`). A negative value (e.g. `-5`) indicates the record belongs to a deleted customer. |
| `subscriptionActive` | int | Active status of the underlying subscription: `1` = Active (placed in job pool), `0` = Frozen (inactive), `-3` = Lead (legacy, pre-December 2017 only). |

## 9. Error Handling

All error responses share a consistent envelope:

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
  "requestAction": "delete",
  "endpoint": "bundleSubscription",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint, or the service bundles feature is not enabled. |
| `400` | A required parameter is missing or has an invalid value (e.g., `isBundleBilling` is not `0` or `1`). |
| `409` | Conflict -- the subscription is already associated with another bundle. |
| `404` | The specified `bundleSubscriptionID`, `subscriptionID`, or `serviceBundleTemplateID` was not found or does not belong to your authorized offices. |
| `500` | Internal server error -- contact FieldRoutes support. |

### Common Error Messages

| Error Message | Cause | Resolution |
| --- | --- | --- |
| `Subscription {id} does not belong to office {id}.` | The subscription is in a different office than your API credentials authorize. | Verify the `subscriptionID` belongs to one of your authorized offices. |
| `Service Bundle Template {id} does not belong to office {id}.` | The template is owned by a different office. | Use a template from your authorized offices, or contact your admin to share the template. |
| `Subscription {id} is already associated with bundle {id}.` | You are trying to create a bundle subscription for a subscription that already belongs to a bundle. | Use the existing bundle subscription, or delete it first before creating a new one. |
| `Parent Bundle {id} does not exist or does not belong to office {id}.` | The specified parent bundle was not found in your authorized offices. | Verify the `parentBundleID` is correct and accessible. |
| `Cannot set bundle as its own parent.` | The `parentBundleID` matches the `bundleSubscriptionID` being updated. | Use a different parent bundle ID, or set `parentBundleID=0` to make it a root bundle. |
| `Cannot delete bundle subscription {id} because it has {n} child bundle(s). Delete child bundles first.` | You are trying to delete a parent bundle that still has children. | Delete all child bundle subscriptions before deleting the parent. |
| `Bundle Subscription {id} does not exist or does not belong to office {id}.` | The bundle subscription was not found or is in an unauthorized office. | Verify the `bundleSubscriptionID` and your API credentials' office access. |

## 11. Full Examples

  
  

### Search for Bundle Subscriptions by Customer

```
## Request
POST /api/bundleSubscription/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "customerIDs": 500,
  "includeData": 1
}

## Response
{
  "params": { /* echoed request parameters */ },
  "tokenUsage": { "requestsReadToday": "1", ... },
  "tokenLimits": {
    "limitReadRequestsPerMinute": 60,
    "limitReadRequestsPerDay": 3000,
    "limitWriteRequestsPerMinute": 60,
    "limitWriteRequestsPerDay": 3000
  },
  "requestAction": "search",
  "endpoint": "bundleSubscription",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "bundleSubscriptionIDs": [101, 102],
  "propertyName": "bundleSubscriptionIDs"
}}
```

  
  

### Search with Date Range Filter

```
## Request
POST /api/bundleSubscription/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "dateCreatedStart": "2026-01-01",
  "dateCreatedEnd": "2026-03-31",
  "isBundleBilling": 1
}

## Response
{
  "params": { /* echoed request parameters */ },
  "tokenUsage": { "requestsReadToday": "1", ... },
  "tokenLimits": {
    "limitReadRequestsPerMinute": 60,
    "limitReadRequestsPerDay": 3000,
    "limitWriteRequestsPerMinute": 60,
    "limitWriteRequestsPerDay": 3000
  },
  "requestAction": "search",
  "endpoint": "bundleSubscription",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "bundleSubscriptionIDs": [101, 102],
  "propertyName": "bundleSubscriptionIDs"
}}
```

  
  

### Get Bundle Subscriptions by ID

```
## Request
POST /api/bundleSubscription/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "bundleSubscriptionIDs": [101, 102]
}

## Response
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
  "count": 2,
  "bundleSubscriptions": [
    { "bundleSubscriptionID": "101", /* ... */ },
    { "bundleSubscriptionID": "102", /* ... */ }
  ],
  "propertyName": "bundleSubscriptions"
}}
```

  
  

### Create a Root Bundle Subscription

```
## Request
POST /api/bundleSubscription/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "subscriptionID": 5001,
  "serviceBundleTemplateID": 7,
  "isBundleBilling": 1
}

## Response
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

  
  

### Create a Child Bundle Subscription

```
## Request
POST /api/bundleSubscription/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "subscriptionID": 5002,
  "serviceBundleTemplateID": 7,
  "parentBundleID": 201,
  "isBundleBilling": 0
}

## Response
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

  
  

### Update Bundle Billing Mode

```
## Request
POST /api/bundleSubscription/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "bundleSubscriptionID": 201,
  "isBundleBilling": 0
}

## Response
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

  
  

### Move a Child to a Different Parent

```
## Request
POST /api/bundleSubscription/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "bundleSubscriptionID": 202,
  "parentBundleID": 210
}

## Response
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

  
  

### Convert a Child to a Root Bundle

```
## Request -- pass parentBundleID=0 to clear the parent
POST /api/bundleSubscription/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "bundleSubscriptionID": 202,
  "parentBundleID": 0
}

## Response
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

  
  

### Delete a Bundle Subscription

```
## Request -- delete child first, then parent
POST /api/bundleSubscription/delete HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "bundleSubscriptionID": 202
}

## Response
{
  "params": { /* echoed request parameters */ },
  "tokenUsage": { "requestsReadToday": "1", ... },
  "tokenLimits": {
    "limitReadRequestsPerMinute": 60,
    "limitReadRequestsPerDay": 3000,
    "limitWriteRequestsPerMinute": 60,
    "limitWriteRequestsPerDay": 3000
  },
  "requestAction": "delete",
  "endpoint": "bundleSubscription",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```

  
  

### Delete Failure -- Has Child Bundles

```
## Request -- attempting to delete a parent with active children
POST /api/bundleSubscription/delete HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "bundleSubscriptionID": 201
}

## Response
{
  "params": { /* echoed request parameters */ },
  "tokenUsage": { "requestsReadToday": "1", ... },
  "tokenLimits": {
    "limitReadRequestsPerMinute": 60,
    "limitReadRequestsPerDay": 3000,
    "limitWriteRequestsPerMinute": 60,
    "limitWriteRequestsPerDay": 3000
  },
  "requestAction": "delete",
  "endpoint": "bundleSubscription",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```

  
  

### Create Failure -- Subscription Already in a Bundle

```
## Request
POST /api/bundleSubscription/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "subscriptionID": 5001,
  "serviceBundleTemplateID": 12
}

## Response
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
