---
title: "Contact Types"
slug: "contact-types"
updated: 2026-10-16T22:28:57Z
published: 2026-10-16T22:28:57Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/contact-types"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Contact Types

FR
    FieldRoutes

# Contact Types API Reference

Create, retrieve, update, and manage contact types used to classify notes and customer contact records.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Contact Types API manages **Contact Types** — classification labels used to categorize notes, customer interactions, and different kinds of contact within the FieldRoutes platform. Each contact type belongs to a specific office or is defined globally (`officeID = -1`) for use across all offices.

Contact types can optionally be assigned to one or more **Contact Type Categories** via category assignments, enabling hierarchical organization of contact classifications.

Common use-cases include:

- Retrieving the list of available contact types for a given office to populate dropdown menus or classification filters.
- Creating new contact types (e.g. "Follow-Up Call", "Complaint", "Service Inquiry") to standardize how customer interactions are logged.
- Updating contact type visibility to hide deprecated classifications without deleting them.
- Assigning contact types to categories for structured reporting and filtering.

**Tip**
    Use the `includeData=1` parameter on search requests to retrieve full contact type records (including nested category assignments) in a single API call, reducing round trips.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/contactType/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/contactType/search HTTP/1.1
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

The following fields are returned in full Contact Type records.

| Field | Type | Description |
| --- | --- | --- |
| `contactTypeID` | int | Unique primary key of the contact type. |
| `contactType` | string | Display name of the contact type (e.g. "Phone Call", "Email", "In-Person Visit"). |
| `officeID` | int | The FieldRoutes office that owns this record. `-1` indicates a global contact type available to all offices. |
| `systemNote` | int | Flag indicating whether this is a system-generated contact type. `0` = user-created, `1` = system-generated. System contact types cannot be modified. |
| `visible` | int | Visibility flag. `1` = visible and available for use, `0` = hidden from selection UIs. |
| `contactTypeCategories` | array | Array of category assignment objects. Each entry contains `contactTypeCategoryID`, `contactTypeCategory` (name), and `officeID`. Present when data is retrieved via `getData` or `includeData=1`. |

### Contact Type Category (nested object)

Each entry in the `contactTypeCategories` array has the following structure:

| Field | Type | Description |
| --- | --- | --- |
| `contactTypeID` | int | The parent contact type this category is assigned to. |
| `contactTypeCategoryID` | int | Primary key of the contact type category. |
| `contactTypeCategory` | string | Display name of the category. |
| `officeID` | int | Office that owns this category. |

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
  "endpoint": "contactType",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the contactTypeID of the affected record
  "propertyName": "result"
}}
```

Business-logic rejections (e.g. validation failures) return HTTP `200` with `success: false` and a `message` or `error` field. Always check the `success` flag, not only the HTTP status.

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value (e.g. missing `contactType` on create, non-numeric ID). |
| `404` | Contact type not found for the supplied `contactTypeID`. |
| `500` | Internal server error — contact FieldRoutes support. |

### Common Validation Errors

| Condition | Message |
| --- | --- |
| Invalid category ID on create or update | `"Category {id} does not exists or does not belong to office {officeID}."` |
| Unable to update contact type (DB failure) | `"Unable to update contact type"` |
| Missing required `contactType` parameter | `"contactType is required"` |

## 9. Full Examples

### Example 1: Search All Visible Contact Types for an Office

```
## Request
POST /api/contactType/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "visible": 1,
  "officeIDs": [3]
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
  "endpoint": "contactType",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "contactTypeIDs": [101, 102],
  "propertyName": "contactTypeIDs"
}}
```

### Example 2: Get Full Contact Type Details with Categories

```
## Request
POST /api/contactType/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "includeData": 1,
  "contactTypeIDs": [1, 2]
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
  "endpoint": "contactType",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "contactTypeIDs": [101, 102],
  "propertyName": "contactTypeIDs"
}}
```

### Example 3: Create a New Contact Type with Categories

```
## Request
POST /api/contactType/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "contactType": "Follow-Up Call",
  "officeID": 3,
  "visible": 1,
  "categoryIDs": [10, 15]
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
  "endpoint": "contactType",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the contactTypeID of the affected record
  "propertyName": "result"
}}
```

### Example 4: Create a Global Contact Type (All Offices)

```
## Request
POST /api/contactType/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "contactType": "Service Inquiry",
  "officeID": -1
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
  "endpoint": "contactType",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the contactTypeID of the affected record
  "propertyName": "result"
}}
```

### Example 5: Update a Contact Type Name and Replace Categories

```
## Request
POST /api/contactType/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "contactTypeID": 42,
  "contactType": "Follow-Up Phone Call",
  "categoryIDs": [10, 20]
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
  "endpoint": "contactType",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the contactTypeID of the affected record
  "propertyName": "result"
}}
```

### Example 6: Hide a Contact Type

```
## Request
POST /api/contactType/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "contactTypeID": 42,
  "visible": 0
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
  "endpoint": "contactType",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the contactTypeID of the affected record
  "propertyName": "result"
}}
```
