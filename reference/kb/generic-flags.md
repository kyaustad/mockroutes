---
title: "Generic Flags"
slug: "generic-flags"
updated: 2026-10-16T22:29:16Z
published: 2026-10-16T22:29:16Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/generic-flags"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Generic Flags

FR
    FieldRoutes

# Generic Flags API Reference

Search, retrieve, create, and update generic flags used to tag and categorize customers, subscriptions, appointments, equipment, regions, and affiliate networks.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The **Generic Flags** API manages user-defined flags that can be applied to various entities within the FieldRoutes platform. Generic flags serve as flexible tagging and categorization labels, enabling businesses to segment and filter their data according to custom criteria that go beyond built-in fields.

Each flag has a **type** that determines which entity it can be associated with. Supported entity types include Customers, Subscriptions, Appointments, Equipment Assets, Regions, and Affiliate Networks. Flags can be scoped to a specific office or made globally available across all offices by setting the `officeID` to `-1`.

Common use-cases include:

- Creating customer-level flags (e.g., "VIP", "Government Account", "Referral Source") to drive targeted workflows and reporting.
- Tagging subscriptions with flags to indicate special billing arrangements, promotional tiers, or service-level agreements.
- Filtering appointments by custom flags to identify appointments that require specialized equipment or certifications.
- Building office-specific or global flag libraries to standardize categorization across a multi-office operation.
- Integrating with external CRM or analytics platforms by syncing flag assignments for richer segmentation.

**Tip**
    Generic flags define the available labels. To *assign* a flag to a specific customer, subscription, or other entity, use the **Generic Flag Assignments** endpoint (`/api/genericFlagAssignment/*`).
  **Uniqueness Constraint**
    The `code` field must be unique within the same `officeID` scope. Attempting to create or update a flag with a duplicate code for the same office will result in a validation error.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/genericFlag/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/genericFlag/search HTTP/1.1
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

The following fields are returned in full Generic Flag records. The underlying database table is `genericFlags`, aliased as `gf` in queries.

| Field | Type | Description |
| --- | --- | --- |
| `genericFlagID` | int | Unique primary key identifying the generic flag. |
| `officeID` | int | The office this flag belongs to. A value of `-1` indicates a global flag available to all offices. |
| `officeIDs` | int | Alias for `officeID`. Retained for backward compatibility with existing integrations. |
| `code` | string | Short alphanumeric code that uniquely identifies the flag within an office scope. Used as a human-readable reference in reports and integrations. |
| `description` | string | Descriptive label for the flag, displayed in the UI and assignment dropdowns. |
| `status` | int | Flag status: `1` = Active, `0` = Inactive. Inactive flags are hidden from assignment UIs but remain on existing records. |
| `type` | string | Entity type the flag applies to. Allowed values: `CUST` (Customer), `SUBS` (Subscription), `APPT` (Appointment), `EQAS` (Equipment Asset), `REGN` (Region), `AFN` (Affiliate Network). |
| `dateCreated` | datetime | Timestamp when the flag was created. |
| `dateUpdated` | datetime | Timestamp of the last update to this flag. |

### Flag Type Reference

| Code | Entity | Description |
| --- | --- | --- |
| `CUST` | Customer | Tag customers for segmentation, marketing, or workflow routing. |
| `SUBS` | Subscription | Mark subscriptions with special billing, service-level, or promotional attributes. |
| `APPT` | Appointment | Categorize appointments by service requirements, hazard levels, or scheduling priority. |
| `EQAS` | Equipment Asset | Label equipment for tracking, maintenance scheduling, or compliance purposes. |
| `REGN` | Region | Tag regions for territory management, pricing zones, or regulatory groupings. |
| `AFN` | Affiliate Network | Classify affiliate network partners for commission tracking and lead attribution. |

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
  "requestAction": "update",
  "endpoint": "genericFlag",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the genericFlagID of the affected record
  "propertyName": "result"
}}
```

### Common Error Scenarios

| HTTP Status | Scenario | Example Message |
| --- | --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. | *Error! Invalid authorization keys! Missing authentication credentials.* |
| `403` | The key or token is invalid or expired. | *Error! Invalid authorization keys! Invalid authentication credentials.* |
| `403` | Your API key does not have permission to access the Generic Flags endpoint. | *Access denied.* |
| `400` | A required parameter is missing or has an invalid value. | *Parameter "code" is required.* |
| `400` | The `type` value is not one of the allowed values. | *Invalid value for parameter "type". Allowed values: CUST, SUBS, APPT, EQAS, REGN, AFN.* |
| `400` | The supplied `officeID` does not reference a valid office. | *Office 999 is not a valid officeID.* |
| `409` | A flag with the same `code` already exists for the target office. | *Generic Flag "VIP" code already exists.* |
| `404` | The `genericFlagID` provided for update does not exist. | *Record not found.* |
| `500` | Internal server error -- contact FieldRoutes support. | *Unable to create genericFlag item.* |

## 9. Full Examples

### Example 1: Search for All Active Customer Flags

```
## Request
POST /api/genericFlag/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "status": 1,
  "type": "CUST",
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
  "endpoint": "genericFlag",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "genericFlagIDs": [101, 102],
  "propertyName": "genericFlagIDs"
}}
```

### Example 2: Create a Global Subscription Flag

```
## Request
POST /api/genericFlag/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "code": "PROMO2026",
  "description": "2026 Promotional Pricing",
  "type": "SUBS",
  "officeID": -1,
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
  "requestAction": "create",
  "endpoint": "genericFlag",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the genericFlagID of the affected record
  "propertyName": "result"
}}
```

### Example 3: Create an Office-Specific Appointment Flag

```
## Request
POST /api/genericFlag/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "code": "HAZMAT",
  "description": "Hazardous Materials Required",
  "type": "APPT",
  "officeID": 5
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
  "endpoint": "genericFlag",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the genericFlagID of the affected record
  "propertyName": "result"
}}
```

### Example 4: Update a Flag's Description and Status

```
## Request
POST /api/genericFlag/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "genericFlagID": 42,
  "description": "2026 Spring Promotional Pricing",
  "status": 0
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
  "endpoint": "genericFlag",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the genericFlagID of the affected record
  "propertyName": "result"
}}
```

### Example 5: Get Full Data for Specific Flags

```
## Request
POST /api/genericFlag/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "genericFlagIDs": [10, 15]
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
  "endpoint": "genericFlag",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "genericFlags": [
    {
      "genericFlagID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "genericFlags"
}}
```

### Example 6: Search Flags for a Specific Office

```
## Request
POST /api/genericFlag/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "officeIDs": [3]
}
```
