---
title: "Units"
slug: "units"
updated: 2026-10-16T22:29:52Z
published: 2026-10-16T22:29:52Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/units"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Units

FR
    FieldRoutes

# Units API Reference

Retrieve and search customer property units (buildings, rooms, sub-locations) within the FieldRoutes platform.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Units API provides read-only access to **unit** records in FieldRoutes. A unit represents a sub-location within a customer property, such as an individual building, apartment, room, or treatment zone. Units are always associated with a parent customer record via `customerID`.

Common use-cases include:

- Listing all units belonging to a specific customer to display on a property detail page.
- Looking up units by ID to populate scheduling or service assignment workflows.
- Filtering units by office to generate location inventories or reports.

**Read-Only Endpoint**
    The Units API supports `search` and `get` operations only. Unit records are created and managed through the FieldRoutes application interface or other internal workflows.
  **Result Limits**
    The `search` endpoint returns up to **50,000 IDs**. When `includeData=1` is set, full record data is limited to **1,000 rows** per request. Use pagination or targeted filters for large result sets.
  **Deleted Customers**
    Records returned by this endpoint are scoped to their parent customer. When a customer is deleted, FieldRoutes negates the customer's `officeID` (for example, office `5` becomes `-5`), so records belonging to deleted customers are excluded from normal office-scoped queries.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/unit/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/unit/search HTTP/1.1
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

The following fields are returned in full Unit records when `includeData=1` is set on search or when using the get endpoint.

| Field | Type | Description |
| --- | --- | --- |
| `unitID` | int | Unique primary key identifying the unit. |
| `unitName` | string | Computed display name for the unit, formed by concatenating the building name and description (e.g., `Building A-Suite 101`). |
| `building` | string | The building or structure name that this unit belongs to. |
| `description` | string | A descriptive label for the unit (e.g., room number, floor, zone). |
| `customerID` | int | The ID of the customer who owns this unit. Foreign key to the Customers endpoint. |

**Computed Field**
    The `unitName` field is a server-side concatenation of `building` + `"-"` + `description`. It is not stored directly in the database but is computed at query time for convenience.
  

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
  "endpoint": "unit",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the unitID of the affected record
  "propertyName": "result"
}}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access the Units endpoint or the requested office. |
| `400` | A required parameter is missing or has an invalid value (e.g., non-integer `unitIDs`). |
| `404` | No unit record found for the supplied identifier(s). |
| `500` | Internal server error -- contact FieldRoutes support. |

**Empty Results vs. Errors**
    A search that matches zero records returns `success: true` with an empty `ids` array. A `404` is returned only when the `get` endpoint cannot find the specifically requested ID.
  

## 7. Full Examples

### Example 1: Search for all units belonging to a customer

```
## Request
POST /api/unit/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "customerIDs": 5001,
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
  "endpoint": "unit",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "unitIDs": [101, 102],
  "propertyName": "unitIDs"
}}
```

### Example 2: Search by unit IDs across multiple offices

```
## Request
POST /api/unit/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "officeIDs": 0,
  "unitIDs": [101, 102, 103]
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
  "endpoint": "unit",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "unitIDs": [101, 102],
  "propertyName": "unitIDs"
}}
```

### Example 3: Get a single unit by ID

```
## Request
POST /api/unit/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "unitIDs": 101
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
  "endpoint": "unit",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "units": [
    {
      "unitID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "units"
}}
```

### Example 4: Search with header authentication and data links

```
## Request
POST /api/unit/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "customerIDs": 5001,
  "includeData": 1,
  "dataLink": 1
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
  "endpoint": "unit",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "unitIDs": [101, 102],
  "propertyName": "unitIDs"
}}
```
