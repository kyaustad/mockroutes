---
title: "Service Plan Rounds"
slug: "service-plan-rounds"
updated: 2026-10-16T22:29:38Z
published: 2026-10-16T22:29:38Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/service-plan-rounds"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Service Plan Rounds

FR
    FieldRoutes

# Service Plan Rounds API Reference

Search, retrieve, update, and opt-out of individual service plan rounds within multi-round service plans.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Service Plan Rounds API manages individual **rounds** (steps) within a multi-round service plan. A service plan is a subscription that defines a sequence of service rounds, each with its own date window, prerequisites, and skip/omit status. Service plan rounds are child subscriptions linked to a parent service plan via `parentID`, and are identified by the `SERVICE_ROUND_TYPE` template type.

Common use-cases include:

- Listing all rounds for a customer's service plan to display progress and scheduling windows.
- Updating a round's date window or skip status when rescheduling is needed.
- Opting out of a specific round (which also cancels the associated scheduled appointment).
- Querying rounds by skip status to generate reports on omitted or deferred services.

**Tip**
    Service plan rounds inherit subscription-level filters (e.g., `customerIDs`, `active`, `officeIDs`) from the Subscriptions API. You can combine these with round-specific filters for precise queries.
  **Deleted Customers and Negative `officeID`**
    When a customer is deleted, FieldRoutes soft-deletes the customer and its related records by negating their `officeID` (for example, office `5` becomes `-5`). A negative `officeID` therefore indicates the record belongs to a deleted customer; such records are excluded from normal office-scoped queries.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/servicePlanRound/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/servicePlanRound/search HTTP/1.1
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

Service plan round records include all standard subscription fields plus round-specific fields. The following table shows the round-specific fields; subscription fields (such as `subscriptionID`, `customerID`, `officeID`, `active`, `dateAdded`, etc.) are also included in every record.

### 3.1 Subscription Fields (inherited)

| Field | Type | Description |
| --- | --- | --- |
| `subscriptionID` | int | Unique subscription ID (primary key for the round). |
| `customerID` | int | Customer who owns this subscription. |
| `billToAccountID` | int | Billing account for this subscription. |
| `officeID` | int | Office that manages this subscription. A negative value (e.g. `-5`) indicates the record belongs to a deleted customer. |
| `dateAdded` | datetime | Date the subscription was created (sold date). |
| `active` | int | `1` = active, `0` = frozen, `-3` = lead. |
| `initialQuote` | double | Quoted price for the initial service. |
| `recurringCharge` | double | Recurring charge amount. |
| `contractValue` | decimal | Total contract value. |

### 3.2 Service Plan Round Fields

| Field | Type | Description |
| --- | --- | --- |
| `nextServicePlanRoundID` | int | The `servicePlanRoundID` for this service round. |
| `servicePlanID` | int | The `serviceID` of the parent service plan that this round belongs to. |
| `startDate` | date | Earliest date this round can begin being serviced. |
| `endDate` | date | Latest date this round can be serviced. |
| `prerequisiteServicePlanRoundID` | int | The `servicePlanRoundID` of the prior round that must complete before this round can start. |
| `daysAfterPrerequisite` | int | Number of days to wait after the prerequisite round completes before starting this round. |
| `maxDelay` | int | Maximum number of days to wait before this round must start. |
| `skipped` | enum | Skip/omit status: `NOT_SKIPPED`, `MANUAL_SKIPPED`, or `OMITTED`. |
| `skipReasonID` | int | Foreign key to the skip reason (from `skipReasons` table). Only applicable when `skipped = MANUAL_SKIPPED`. |
| `dateSkipped` | date | Date the skip status was last changed. |

## 8. Error Handling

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
  "requestAction": "optOut",
  "endpoint": "servicePlanRound",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the subscriptionID of the affected record
  "propertyName": "result"
}}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value (e.g., non-existent `subscriptionID`). |
| `400` | The specified subscription is not a `SERVICE_ROUND_TYPE` (optOut only). |
| `400` | The subscription does not belong to the authenticated office. |
| `400` | The `skipReasonID` does not belong to the authenticated office. |
| `404` | Service plan round not found for the supplied identifier. |
| `500` | Internal server error -- contact FieldRoutes support. |

## 9. Full Examples

### Example 1: Search rounds for a customer

```
## Request
POST /api/servicePlanRound/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "active": 1,
  "includeData": 1,
  "customerIDs": [500]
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
  "endpoint": "servicePlanRound",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "servicePlanRoundIDs": [101, 102],
  "propertyName": "servicePlanRoundIDs"
}}
```

### Example 2: Update a round's date window and skip status

```
## Request
POST /api/servicePlanRound/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "subscriptionID": 1002,
  "startDate": "2025-05-15",
  "endDate": "2025-06-15",
  "skipped": "MANUAL_SKIPPED",
  "skipReasonID": 3,
  "skippedNotes": "Customer on vacation"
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
  "endpoint": "servicePlanRound",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the subscriptionID of the affected record
  "propertyName": "result"
}}
```

### Example 3: Opt out of a service plan round

```
## Request
POST /api/servicePlanRound/optOut HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "subscriptionID": 1003,
  "status": 1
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
  "requestAction": "optOut",
  "endpoint": "servicePlanRound",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the subscriptionID of the affected record
  "propertyName": "result"
}}
```

### Example 4: Search skipped rounds for reporting

```
## Request
POST /api/servicePlanRound/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "skipped": "MANUAL_SKIPPED",
  "officeIDs": [1]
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
  "endpoint": "servicePlanRound",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "servicePlanRoundIDs": [101, 102],
  "propertyName": "servicePlanRoundIDs"
}}
```
