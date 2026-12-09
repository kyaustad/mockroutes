---
title: "GL Accounts"
slug: "gl-accounts"
updated: 2026-10-16T22:29:17Z
published: 2026-10-16T22:29:17Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/gl-accounts"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# GL Accounts

FR
    FieldRoutes

# GL Accounts API Reference

Retrieve and search General Ledger accounts used for revenue categorization and financial reporting.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The GL Accounts API provides read-only access to General Ledger (GL) account records in the FieldRoutes platform. GL accounts are used to categorize revenue, map services to accounting codes, and support financial reporting integrations with external accounting software.

Common use-cases include:

- Syncing GL account codes with an external accounting system (QuickBooks, Xero, etc.) for automated revenue mapping.
- Populating GL account dropdowns in custom internal tools or integration dashboards.
- Auditing GL account configuration across offices to ensure consistent financial categorization.

**Tip**
    GL accounts with `officeID = -1` are global accounts available to all offices. When querying, results automatically include both office-specific and global accounts.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/glAccount/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/glAccount/search HTTP/1.1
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

The following fields are returned in full GL Account records.

| Field | Type | Description |
| --- | --- | --- |
| `glAccountID` | int | Unique primary key for the GL account. |
| `glNumber` | int | The GL account number used for accounting classification. |
| `officeID` | int | The office this GL account belongs to. `-1` indicates a global account available to all offices. |
| `title` | string | Display title of the GL account. |
| `description` | string | Detailed description of the GL account's purpose. |
| `visible` | int | Visibility flag: `1` = visible, `0` = hidden. |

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
  "endpoint": "glAccount",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "glAccountIDs": [101, 102],
  "propertyName": "glAccountIDs"
}}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "glAccountIDsNoDataExported": [],
  "glAccounts": [
    {
      "glAccountID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "glAccounts"
}}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value. |
| `404` | No GL account found for the supplied identifier. |
| `500` | Internal server error — contact FieldRoutes support. |

## 7. Full Examples

### Example 1: Search All GL Accounts for an Office

```
## Request
POST /api/glAccount/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "officeIDs": "1",
  "includeData": "1"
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
  "endpoint": "glAccount",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "glAccountIDs": [101, 102],
  "propertyName": "glAccountIDs"
}}
```

### Example 2: Get a Specific GL Account

```
## Request
POST /api/glAccount/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "glAccountIDs": "10"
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
  "endpoint": "glAccount",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "glAccounts": [
    {
      "glAccountID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "glAccounts"
}}
```

### Example 3: Search GL Accounts by Number

```
## Request — Look up a GL account by its GL number
POST /api/glAccount/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "glNumber": "4000",
  "includeData": "1"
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
  "endpoint": "glAccount",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "glAccountIDs": [101, 102],
  "propertyName": "glAccountIDs"
}}
```
