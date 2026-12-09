---
title: "Service Types"
slug: "service-types"
updated: 2026-10-16T22:29:40Z
published: 2026-10-16T22:29:40Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/service-types"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Service Types

FR
    FieldRoutes

# Service Types API Reference

Retrieve and search service type definitions that drive subscriptions, scheduling, and billing across your FieldRoutes account.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The **Service Types** endpoint provides read-only access to the service type definitions configured for your FieldRoutes offices. Service types are the foundational building blocks of the platform — they define the kind of work performed (e.g., General Pest Control, Termite Inspection, Lawn Treatment) and carry default settings for pricing, scheduling frequency, billing cadence, and appointment duration.

Every subscription in FieldRoutes is linked to a service type, and every appointment ticket references one. Understanding the service type catalog is essential for any integration that creates subscriptions, schedules services, or displays service offerings to end users.

Service types are classified by a `templateType` field that distinguishes standard service subscriptions from service plans and service rounds. This endpoint returns types with template classifications of `SERVICE_TYPE`, `SERVICE_PLAN_TYPE`, and `SERVICE_ROUND_TYPE`. Bundle-related template types (`SERVICE_BUNDLE_TYPE`, `SERVICE_BUNDLE_CHILD_TYPE`) are managed through the Service Bundle API and are not returned here.

Common use-cases include:

- Populating a service selection dropdown in a sales or self-service portal with available service types for an office.
- Retrieving default pricing (initial charge, recurring charge, minimum charges) to pre-fill subscription creation forms.
- Synchronizing the service type catalog to an external CRM, ERP, or accounting system.
- Filtering service types by category, frequency, or template type to build targeted service offerings.
- Looking up QuickBooks account mappings for revenue recognition and accounting integrations.

**Read-Only Endpoint**
    The Service Types API supports `search` and `getData` operations only. Service types are configured through the FieldRoutes administration UI and cannot be created, updated, or deleted via the API.
  **Global vs. Office-Specific Types**
    Service types with `officeID = -1` are global types available to all offices. Office-specific types are only visible to their owning office. When querying, always filter by `officeIDs` to ensure you receive the correct catalog for your context.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/serviceType/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/serviceType/search HTTP/1.1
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

The following fields are returned in full Service Type records when using the `getData` endpoint or when `includeData=1` is passed to the `search` endpoint.

| Field | Type | Description |
| --- | --- | --- |
| `typeID` | int | Unique primary key identifier for the service type. |
| `officeID` | int | The FieldRoutes office this service type belongs to. A value of `-1` indicates a global service type available to all offices. |
| `description` | string | Human-readable name/description of the service type (e.g., "General Pest Control", "Termite Inspection"). |
| `frequency` | int | Default service frequency in days. Special values: `-1` = As Needed, `0` = One Time, `-3` = Custom Schedule. Positive values represent the number of days between recurring services. |
| `defaultCharge` | double | Default recurring service charge amount. Returns `0` if no recurring ticket template is configured for this service type. |
| `category` | string | Category grouping for the service type (e.g., "Pest Control", "Lawn Care", "Termite"). Used for filtering and reporting. |
| `reservice` | int | Flag indicating whether this is a reservice type. `1` = reservice type (used for follow-up treatments at no additional charge), `0` = standard service type. |
| `defaultLength` | int | Default appointment duration in minutes. Used by the scheduling engine to allocate time on technician routes. |
| `defaultInitialCharge` | double | Default initial service charge for new subscriptions. If no initial ticket template is configured, the office-level default initial quote is returned instead. |
| `initialID` | int | The service type ID used for the initial service appointment. `0` if no separate initial service type is configured (the same type is used for both initial and recurring). |
| `minimumRecurringCharge` | decimal | Minimum allowed recurring charge for subscriptions created from this service type. Prevents underpricing during sales. |
| `minimumInitialCharge` | decimal | Minimum allowed initial charge for subscriptions created from this service type. |
| `regularService` | int | `1` if the service type is marked as a regular (recurring) service, `0` otherwise. |
| `initial` | int | `1` if the service type is marked as an initial service, `0` otherwise. Initial services represent the first visit of a subscription. |
| `seasonStart` | date | Season start date for seasonal services (`YYYY-MM-DD`). Services of this type are only scheduled within the season window. |
| `seasonEnd` | date | Season end date for seasonal services (`YYYY-MM-DD`). |
| `glAccountID` | int | General Ledger account ID for revenue reporting and accounting integration. |
| `sentricon` | int | `1` if this is a Sentricon service type. When a Sentricon service is completed, it automatically reports to Sentricon Web Services. A customer may only have one active Sentricon subscription at a time. |
| `visible` | int | `1` if visible in selection UIs, `0` if hidden. Hidden service types still function but are not shown to users creating new subscriptions. |
| `defaultFollowupDelay` | int | Default number of days after a completed service before a follow-up is automatically scheduled. |
| `salesVisible` | int | `1` if visible in the sales/mobile UI, `0` if hidden from sales representatives. |
| `billingFrequency` | int | Default billing frequency for subscriptions created from this service type. `-1` = After each completed service, `0` = One-time billing, positive values = frequency in days (e.g., `30` = monthly, `90` = quarterly). |
| `billingTermsDays` | int | Net billing days for subscriptions created from this service type. `-1` means defer to the office-level billing terms preference. |
| `templateType` | string | Service type template classification. Possible values: `SERVICE_TYPE` (standard service subscription), `SERVICE_PLAN_TYPE` (service plan), `SERVICE_ROUND_TYPE` (service round). Note: `SERVICE_BUNDLE_TYPE` and `SERVICE_BUNDLE_CHILD_TYPE` are not stored in the serviceTypes table and will not be returned by this endpoint. |

### QuickBooks Account Data (optional nested object)

When `includeQuickBooksAccount=1` is passed to the `getData` endpoint, each service type record includes a nested `quickBooks` array with the following fields:

| Field | Type | Description |
| --- | --- | --- |
| `serviceTypeID` | int | The service type ID this QuickBooks mapping belongs to. |
| `accountType` | string | The QuickBooks account type. Always `Income` for active mappings returned by this endpoint. |
| `GLNumber` | string | The General Ledger number from the QuickBooks account. |
| `AccountName` | string | The display name of the QuickBooks account, formatted as the title followed by the GL number (e.g., "Pest Control Revenue - 4100"). |

## 6. Error Handling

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
  "requestAction": "get",
  "endpoint": "serviceType",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the typeID of the affected record
  "propertyName": "result"
}}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access the Service Types endpoint. |
| `400` | A required parameter is missing or has an invalid value (e.g., non-numeric ID, invalid `templateType` value). |
| `404` | No service type found for the supplied identifier(s). |
| `500` | Internal server error — contact FieldRoutes support. |

### Common Scenarios

| Condition | Behavior |
| --- | --- |
| No filters provided to `search` | Returns all service types for the authenticated office(s), up to the 50,000 record limit. |
| Invalid `typeIDs` passed to `getData` | Returns an empty `data` object with `success: true`. |
| `includeQuickBooksAccount=1` but no QBO tables exist | The `quickBooks` array is omitted or empty. No error is raised. |
| Requesting a `typeID` that belongs to a different office | The record is excluded from results. No error is raised — it simply does not appear in the response. |

## 7. Full Examples

### Example 1: Search All Service Types for an Office

```
## Request
POST /api/serviceType/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "officeIDs": 3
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
  "endpoint": "serviceType",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "serviceTypeIDs": [101, 102],
  "propertyName": "serviceTypeIDs"
}}
```

### Example 2: Search with Full Data and Category Filter

```
## Request
POST /api/serviceType/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "officeIDs": 3,
  "category": "Pest Control",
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
  "endpoint": "serviceType",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "serviceTypeIDs": [101, 102],
  "propertyName": "serviceTypeIDs"
}}
```

### Example 3: Filter by Template Type

```
## Request — find all service plan types
POST /api/serviceType/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "officeIDs": 3,
  "templateType": "SERVICE_PLAN_TYPE",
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
  "endpoint": "serviceType",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "serviceTypeIDs": [101, 102],
  "propertyName": "serviceTypeIDs"
}}
```

### Example 4: Get Service Type Data with QuickBooks Accounts

```
## Request
POST /api/serviceType/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "typeIDs": "14,22",
  "includeQuickBooksAccount": 1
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
  "endpoint": "serviceType",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "serviceTypes": [
    {
      "typeID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "serviceTypes"
}}
```

### Example 5: Find Sentricon Service Types

```
## Request
POST /api/serviceType/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "officeIDs": 3,
  "sentricon": 1,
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
  "endpoint": "serviceType",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "serviceTypeIDs": [101, 102],
  "propertyName": "serviceTypeIDs"
}}
```
