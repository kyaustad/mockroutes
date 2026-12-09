---
title: "Customer Sources"
slug: "customer-sources"
updated: 2026-10-16T22:29:00Z
published: 2026-10-16T22:29:00Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/customer-sources"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Customer Sources

FR
    FieldRoutes

# Customer Sources API Reference

Search and retrieve customer lead sources configured for your offices.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The **Customer Sources** API provides read-only access to the lead/referral sources configured for each office within FieldRoutes. Customer sources track how customers were acquired (e.g., Internet, Referral, Door Knock) and are referenced by customer records, subscriptions, and reporting widgets throughout the platform.

Common use-cases include:

- Populating a drop-down of available lead sources in a custom CRM or sales integration.
- Syncing source definitions to an external reporting or BI tool.
- Looking up source details by ID when processing customer records from other endpoints.

**Read-Only Endpoint**
    The Customer Sources endpoint exposes `search` and `getData` methods only. Sources are managed through the FieldRoutes admin UI under Settings → Customer Sources.
  **Office Scoping**
    Results are automatically scoped to the offices associated with your API credentials. Sources with `officeID = -1` (global sources) are included in all queries. Use the `officeIDs` filter to explicitly target specific offices.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/customerSource/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/customerSource/search HTTP/1.1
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

The following fields are returned in full Customer Source records. The underlying database table is `customerSources`, aliased as `cc` in queries.

| Field | Type | Description |
| --- | --- | --- |
| `sourceID` | int | Unique primary key identifying the customer source. |
| `officeID` | int | The FieldRoutes office that owns this source. A value of `-1` indicates a global source available to all offices. |
| `source` | string | Display name of the source (e.g., "Internet", "Referral", "Door Knock"). |
| `salesRoutesDefault` | int | Set to `1` if this source is the default selection in the mobile sales app (SalesRoutes). `0` otherwise. |
| `visible` | string | Controls visibility of the source in selection UIs. Determines whether the source appears as an option when assigning sources to customers or subscriptions. |
| `dealsSource` | int | Set to `1` if this source is associated with the Deals feature. `0` otherwise. |
| `systemReserved` | int | Set to `1` if this source is system-protected and cannot be edited. `0` otherwise. |
| `subSourceRequired` | int | Set to `1` if a sub-source must be selected whenever this source is used. `0` otherwise. |
| `subsources` | array | Nested list of sub-sources that belong to this source (see below). Empty array if the source has none. |

### Sub-Source Fields

Each entry in the `subsources` array has the following fields, ordered by `subsourceID` ascending:

| Field | Type | Description |
| --- | --- | --- |
| `subsourceID` | int | Unique identifier of the sub-source. This is the value accepted by `subSourceID` on customer and subscription create/update. |
| `sourceID` | int | The parent source this sub-source belongs to. |
| `subsource` | string | Display name of the sub-source. |
| `visible` | int | Whether the sub-source is shown in selection UIs. |
| `officeID` | int | The office that owns the sub-source. |

**Primary Key**
    The primary key for this endpoint is `sourceID`. This is the identifier used in search results, getData calls, and cross-references from other endpoints such as Customers (`customerSourceID` field) and Subscriptions (`sourceID` field).
  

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
  "endpoint": "customerSource",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the sourceID of the affected record
  "propertyName": "result"
}}
```

Business-logic rejections (e.g. validation failures) return HTTP `200` with `success: false` and a `message` field instead of `error`. Always check the `success` flag, not only the HTTP status.

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value (e.g. non-numeric ID). |
| `404` | No source found for the supplied identifier. |
| `200` + `success:false` | Business rule violation — see the `message` field for details. |
| `500` | Internal server error — contact FieldRoutes support. |

### Common Error Scenarios

| Condition | Response |
| --- | --- |
| No authentication credentials provided | HTTP `401` with error message indicating missing credentials. |
| Invalid or expired API key | HTTP `403` with error message indicating invalid credentials. |
| Requesting sourceIDs outside permitted offices | Sources silently omitted from results (no error returned). |
| Empty search result | HTTP `200` with `success: true`, empty `ids` array, and empty `data` object (if `includeData=1`). |
| getData called without sourceIDs | HTTP `200` with empty data array. |

## 7. Full Examples

### Example 1: List All Sources for the Default Office

```
## Request
POST /api/customerSource/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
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
  "endpoint": "customerSource",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "customerSourceIDs": [101, 102],
  "propertyName": "customerSourceIDs"
}}
```

### Example 2: Search for the Mobile App Default Source

```
## Request
POST /api/customerSource/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "salesRoutesDefault": 1,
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
  "endpoint": "customerSource",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "customerSourceIDs": [101, 102],
  "propertyName": "customerSourceIDs"
}}
```

### Example 3: Search by Source Name

```
## Request
POST /api/customerSource/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "source": "Internet",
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
  "endpoint": "customerSource",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "customerSourceIDs": [101, 102],
  "propertyName": "customerSourceIDs"
}}
```

### Example 4: Retrieve Specific Sources by ID

```
## Request
POST /api/customerSource/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "sourceIDs": [10, 11]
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
  "endpoint": "customerSource",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "customerSources": [
    {
      "sourceID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "customerSources"
}}
```

### Example 5: Search Sources Across Multiple Offices

```
## Request
POST /api/customerSource/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "includeData": 1,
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
  "endpoint": "customerSource",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "customerSourceIDs": [101, 102],
  "propertyName": "customerSourceIDs"
}}
```
