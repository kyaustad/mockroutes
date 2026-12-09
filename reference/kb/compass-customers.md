---
title: "Compass Customers"
slug: "compass-customers"
updated: 2026-10-16T22:28:54Z
published: 2026-10-16T22:28:54Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/compass-customers"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Compass Customers

FR
    FieldRoutes

# Compass Customers API Reference

Retrieve marketing-attributed customer data from the Compass analytics platform.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Compass Customers API provides **read-only** access to customer data enriched with marketing attribution from the Compass analytics platform. It consolidates customer subscriptions, form leads, and call leads from service centers associated with your offices, providing a unified view of marketing-driven customer acquisition.

Common use-cases include:

- Analyzing marketing ROI by correlating customer acquisitions with their lead sources.
- Building dashboards that display customer subscription values alongside their marketing attribution.
- Exporting compass customer data for integration with external CRM or BI tools.

**Compass Integration Required**
    This endpoint requires an active Compass marketing portal integration. Offices without a configured service center will return empty results.
  **Tip**
    The `dateAdded` filter supports multiple operators including `BETWEEN`, `&gt;=`, `&lt;=`, `=`, and `!=` for flexible date range queries.
  **Deleted Customers and Negative `officeID`**
    When a customer is deleted, FieldRoutes soft-deletes the customer and its related records by negating their `officeID` (for example, office `5` becomes `-5`). A negative `officeID` therefore indicates the record belongs to a deleted customer; such records are excluded from normal office-scoped queries.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/compassCustomer/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/compassCustomer/search HTTP/1.1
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

The following fields are returned in full Compass Customer records.

| Field | Type | Description |
| --- | --- | --- |
| `customerID` | int | Unique customer identifier (primary key). |
| `officeID` | int | The ID of the office this customer belongs to. A negative value (e.g. `-5`) indicates the record belongs to a deleted customer. |
| `name` | string | The full name of the customer (first name + last name). |
| `dateAdded` | string | The date the customer was created in the system. |
| `serviceType` | string | Comma-separated list of all subscription descriptions associated with the customer. |
| `contractValue` | decimal | Total contract value summed across all subscriptions associated with the customer. |
| `leadSource` | string | Marketing lead source attribution for this customer (e.g., Google Ads, direct). Set to `(direct)` if no source is available. |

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
  "endpoint": "compassCustomer",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "compassCustomerIDs": [101, 102],
  "propertyName": "compassCustomerIDs"
}}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "compassCustomerIDsNoDataExported": [],
  "compassCustomers": [
    {
      "customerID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "compassCustomers"
}}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value. |
| `404` | Record not found for the supplied identifier. |
| `500` | Internal server error — contact FieldRoutes support. |

## 7. Full Examples

### Example 1: Search compass customers by date range

```
## Request
POST /api/compassCustomer/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "dateAdded[operator]": "BETWEEN",
  "includeData": 1,
  "dateAdded[value]": ["2025-01-01", "2025-03-31"]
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
  "endpoint": "compassCustomer",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "compassCustomerIDs": [101, 102],
  "propertyName": "compassCustomerIDs"
}}
```

### Example 2: Search compass customers by office

```
## Request
POST /api/compassCustomer/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "dateAdded[operator]": ">=",
  "dateAdded[value]": "2025-06-01",
  "officeIDs": [1, 2]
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
  "endpoint": "compassCustomer",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "compassCustomerIDs": [101, 102],
  "propertyName": "compassCustomerIDs"
}}
```

### Example 3: Get specific compass customer records

```
## Request
POST /api/compassCustomer/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "customerIDs": [1001, 1002]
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
  "endpoint": "compassCustomer",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "compassCustomers": [
    {
      "customerID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "compassCustomers"
}}
```
