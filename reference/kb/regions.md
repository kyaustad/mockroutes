---
title: "Regions"
slug: "regions"
updated: 2026-10-16T22:29:32Z
published: 2026-10-16T22:29:32Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/regions"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Regions

FR
    FieldRoutes

# Regions API Reference

Search and retrieve geographic regions used for territory management, routing, and reporting.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Regions API provides read-only access to geographic regions configured within FieldRoutes. Regions define geographic boundaries used for territory management, technician routing, sales assignments, and reporting filters. Each region belongs to a specific office and is defined by a set of latitude/longitude bounding points.

Common use-cases include:

- Retrieving all active regions for an office to populate a territory selection dropdown.
- Looking up region details (including boundary points) for map visualization and route planning.
- Filtering regions by creation date to synchronize new territory definitions with an external system.

**Tip**
    This is a read-only endpoint. Regions are managed in **Admin > Preferences > Regions**. Use `search` to retrieve matching region IDs (with optional full data), and `getData` to fetch full records for a known set of IDs. There are no create, update, or delete methods available through this API.
  **Result Limits**
    The `search` endpoint returns up to **50,000** region IDs. The `getData` endpoint returns up to **1,000** full records per request. When `includeData=1` is used with `search`, the data payload is also capped at 1,000 records.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/region/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/region/search HTTP/1.1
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

The following fields are returned in full Region records. The underlying database table is `regions` (aliased as `rr` internally).

| Field | Type | Description |
| --- | --- | --- |
| `regionIDs` | int | Unique primary key identifying the region. Returned as the key name `regionIDs` in data records. |
| `officeIDs` | int | The FieldRoutes office ID that owns this region. A value of `-1` indicates the region is available to all offices. |
| `description` | string | Human-readable description or name of the region (e.g., "North Dallas", "Downtown Service Area"). |
| `created` | datetime | Timestamp when the region was created. |
| `deleted` | datetime | Timestamp when the region was soft-deleted. `NULL` or `0000-00-00 00:00:00` if the region has not been deleted. |
| `points` | string | Latitude and longitude bounding points that define the region's geographic boundary. Points are separated by colons (e.g., `32.7767:-96.7970:32.8000:-96.8100`). |
| `type` | string | The type classification of the region. |
| `active` | string | Active status for the region. Typically `"1"` for active, `"0"` for inactive. |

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
  "endpoint": "region",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the regionID of the affected record
  "propertyName": "result"
}}
```

Business-logic rejections (e.g., validation failures) return HTTP `200` with `success: false` and a `message` field instead of `error`. Always check the `success` flag, not only the HTTP status.

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access the Regions endpoint. |
| `400` | A required parameter is missing or has an invalid value (e.g., non-numeric region ID, invalid date format). |
| `404` | No region found for the supplied identifier(s). |
| `200` + `success:false` | Business rule violation — see the `message` field for details. |
| `500` | Internal server error — contact FieldRoutes support. |

### Common Error Scenarios

| Condition | Behavior |
| --- | --- |
| No filters provided to `/search` | Returns all regions accessible to your API credentials (up to 50,000 IDs). |
| Invalid `regionIDs` passed to `/getData` | Returns an empty data set rather than an error. |
| Region IDs belonging to another office | Those records are silently excluded from the response; no error is raised. |

## 7. Full Examples

### Example 1: Search All Active Regions for an Office

```
## Request
POST /api/region/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "officeIDs": 3,
  "active": 1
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
  "endpoint": "region",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "regionIDs": [101, 102],
  "propertyName": "regionIDs"
}}
```

### Example 2: Search with Full Data Included

```
## Request
POST /api/region/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "officeIDs": 3,
  "active": 1,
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
  "endpoint": "region",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "regionIDs": [101, 102],
  "propertyName": "regionIDs"
}}
```

### Example 3: Get Full Data for Specific Region IDs

```
## Request
POST /api/region/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "regionIDs": "101,102"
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
  "endpoint": "region",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "regions": [
    {
      "regionID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "regions"
}}
```

### Example 4: Search Regions by Description

```
## Request
POST /api/region/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "description": "North Dallas",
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
  "endpoint": "region",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "regionIDs": [101, 102],
  "propertyName": "regionIDs"
}}
```

### Example 5: Find Deleted Regions

```
## Request — find regions that have been soft-deleted
POST /api/region/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "officeIDs": 3,
  "active": 0,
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
  "endpoint": "region",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "regionIDs": [101, 102],
  "propertyName": "regionIDs"
}}
```
