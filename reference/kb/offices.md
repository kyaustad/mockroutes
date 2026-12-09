---
title: "Offices"
slug: "offices"
updated: 2026-10-16T22:29:25Z
published: 2026-10-16T22:29:25Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/offices"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Offices

FR
    FieldRoutes

# Offices API Reference

Retrieve office locations, contact details, preferences, and geographic coordinates.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Offices API provides read-only access to **office location records** in FieldRoutes. Each office represents a physical branch or operational location within a company. Office data is sourced from the `offices` table joined with the `preferences` table, combining core office identity with detailed contact, address, and configuration information.

The Offices endpoint supports two operations: **search** (to find office IDs by filter criteria) and **getData** (to retrieve full office records including address, contact details, invoice address, and geographic coordinates). This is a read-only endpoint — offices cannot be created, updated, or deleted through the API.

Common use-cases include:

- Retrieving a list of all offices under a company for populating office selector dropdowns in external applications.
- Looking up an office's physical address and geographic coordinates for map-based routing and territory visualization.
- Fetching office contact details (phone number, email, website) for customer-facing communications and branded documents.
- Obtaining invoice address information for billing integrations and financial reporting systems.
- Reading caution statements and service notification notes configured per-office for display in customer communications.

**Read-Only Endpoint**
    The Offices API is read-only. Only `search` and `getData` operations are available. Office configuration changes must be made through the FieldRoutes Admin interface.
  **Result Limit**
    The search endpoint returns a maximum of **50,000** office IDs per request. For companies with a large number of offices, use the `officeID` or `companyID` filter to narrow results.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/office/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/office/search HTTP/1.1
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

The following fields are returned in full Office records. Data is sourced from the `offices` table (aliased `oo`) joined with the `preferences` table (aliased `pp`) on `officeID`.

| Field | Type | Source | Description |
| --- | --- | --- | --- |
| `officeID` | int | offices | Unique primary key identifying the office. This is the main identifier used to reference offices across all FieldRoutes endpoints. |
| `officeName` | string | offices | Display name of the office. Used in reports, dropdowns, and customer-facing documents to identify the branch location. |
| `companyID` | int | offices | The ID of the parent company that this office belongs to. A company can have multiple offices, and this field links the office to its corporate entity. |
| `licenseNumber` | int | preferences | The pest control or business license number assigned to this office. Required for regulatory compliance and printed on service documents and agreements. |
| `contactNumber` | string | preferences | Primary phone number for the office. Displayed on customer-facing communications, invoices, and used as the callback number on service notifications. |
| `contactEmail` | string | preferences | Primary email address for the office. Used as the reply-to address on automated customer emails and for general office correspondence. |
| `website` | string | preferences | The office's website URL. Included in customer communications and marketing materials to direct customers to online resources. |
| `timeZone` | string | preferences | The IANA time zone code for the office (e.g., `America/New_York`, `America/Chicago`). Determines local time display for scheduling, appointment windows, and service notifications. |
| `address` | string | preferences | Physical street address of the office. Used for routing calculations, service territory mapping, and printed on official documents. |
| `city` | string | preferences | City where the office is located. |
| `state` | string | preferences | State or province code for the office location (e.g., `TX`, `FL`, `CA`). |
| `zip` | string | preferences | ZIP or postal code for the office location. |
| `invoiceAddress` | string | preferences | Street address used on invoices and billing documents. May differ from the physical office address when a separate billing or P.O. Box address is configured. |
| `invoiceCity` | string | preferences | City for the invoice/billing address. |
| `invoiceState` | string | preferences | State or province code for the invoice/billing address. |
| `invoiceZip` | string | preferences | ZIP or postal code for the invoice/billing address. |
| `cautionStatements` | string | preferences | Service notification notes and caution statements configured under *Admin > Preferences > Customer Preferences > Customer Communication*. These statements are appended to service notification emails and documents to provide safety information or regulatory disclaimers to customers. |
| `officeLatitude` | double | preferences | Geographic latitude coordinate of the office location. Used for map rendering, distance calculations, and route optimization features. |
| `officeLongitude` | double | preferences | Geographic longitude coordinate of the office location. Used together with `officeLatitude` for geospatial operations. |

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
  "endpoint": "office",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the officeID of the affected record
  "propertyName": "result"
}}
```

Business-logic rejections (e.g., requesting an office that does not exist) return HTTP `200` with `success: false` and a `message` field instead of `error`. Always check the `success` flag, not only the HTTP status.

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access the Offices endpoint. |
| `400` | A required parameter is missing or has an invalid value (e.g., non-numeric `officeID`). |
| `404` | No office found for the supplied identifier. |
| `200` + `success:false` | Business rule violation — see the `message` field for details. |
| `500` | Internal server error — contact FieldRoutes support. |

### Common Error Scenarios

| Condition | Behavior |
| --- | --- |
| No offices match the filter criteria | Returns `success: true` with an empty `ids` array and `count: 0`. |
| Invalid `officeID` in getData | Returns `success: true` with an empty `data` object (no matching record). |
| Requesting `officeID = 0` or negative values | Excluded by the built-in filter `officeID &gt; 0`; returns empty results. |
| API key lacks office access | Returns `403` with an authentication error message. |

## 7. Full Examples

### Example 1: List All Office IDs

```
## Request
POST /api/office/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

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
  "endpoint": "office",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "officeIDs": [101, 102],
  "propertyName": "officeIDs"
}}
```

### Example 2: Search Offices by Company with Full Data

```
## Request
POST /api/office/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "companyID": 100,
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
  "endpoint": "office",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "officeIDs": [101, 102],
  "propertyName": "officeIDs"
}}
```

### Example 3: Get a Single Office by ID

```
## Request
POST /api/office/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "officeID": 1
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
  "endpoint": "office",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "offices": [
    {
      "officeID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "offices"
}}
```

### Example 4: Search for a Specific Office

```
## Request
POST /api/office/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "officeID": 2,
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
  "endpoint": "office",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "officeIDs": [101, 102],
  "propertyName": "officeIDs"
}}
```

### Example 5: Empty Search Result

```
## Request — searching for a non-existent company
POST /api/office/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "companyID": 99999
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
  "endpoint": "office",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "officeIDs": [101, 102],
  "propertyName": "officeIDs"
}}
```
