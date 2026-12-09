---
title: "Knocks"
slug: "knocks"
updated: 2026-10-29T16:47:18Z
published: 2026-10-29T16:47:18Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/knocks"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Knocks

FR
    FieldRoutes

# Knocks API Reference

Retrieve door-to-door knock interaction records from the FieldRoutes sales tracking system.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The **Knocks** endpoint provides read-only access to door-to-door knock interaction records. Each knock represents a single sales interaction at a door and can reference either a competitor or an objection depending on the knock type.

Common use-cases include:

- Retrieving all knocks for a specific door to review sales rep activity.
- Building analytics dashboards to track knock volume and outcomes over time.
- Exporting knock data to external CRM or reporting systems for analysis.

**Tip**
    This is a read-only endpoint. Only `search` and `getData` methods are available. The knock `type` field determines whether `serviceID` references a competitor (`type=0`) or an objection (`type=1`).
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/knock/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/knock/search HTTP/1.1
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

The following fields are returned in full Knock records.

| Field | Type | Description |
| --- | --- | --- |
| `knockID` | int | Unique primary key for the knock record. |
| `type` | int | Knock type indicator. `0` = the `serviceID` references a competitor; `1` = the `serviceID` references an objection. |
| `doorID` | int | The door (prospect address) this knock is associated with. |
| `serviceID` | int | References a competitor ID (when `type=0`) or an objection ID (when `type=1`). |
| `employeeID` | int | The employee (sales rep) who performed the knock. |
| `dateAdded` | date | Date when the knock was created. |
| `dateUpdated` | date | Date when the knock was last updated. |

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
  "endpoint": "knock",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "knockIDs": [101, 102],
  "propertyName": "knockIDs"
}}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "knockIDsNoDataExported": [],
  "knocks": [
    {
      "knockID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "knocks"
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

### Example 1: Search knocks by door ID with full data

```
## Request
POST /api/knock/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "doorID": 542,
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
  "endpoint": "knock",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "knockIDs": [101, 102],
  "propertyName": "knockIDs"
}}
```

### Example 2: Get a single knock by ID

```
## Request
POST /api/knock/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "knockID": 101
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
  "endpoint": "knock",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "knocks": [
    {
      "knockID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "knocks"
}}
```

### Example 3: Search knocks by date range

```
## Request
POST /api/knock/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "dateAdded": "2025-03-01",
  "dateAdded": "2025-03-31"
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
  "endpoint": "knock",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "knockIDs": [101, 102],
  "propertyName": "knockIDs"
}}
```
