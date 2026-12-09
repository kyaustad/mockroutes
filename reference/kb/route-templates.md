---
title: "Route Templates"
slug: "route-templates"
updated: 2026-10-16T22:29:35Z
published: 2026-10-16T22:29:35Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/route-templates"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Route Templates

FR
    FieldRoutes

# Route Templates API Reference

Retrieve route template configurations used to define routing patterns and default route assignments for offices.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Route Templates API provides read-only access to **route template** records. Route templates define reusable routing configurations that offices use when creating and organizing daily routes. Each template is associated with an office and determines the default name and visibility settings for routes built from it.

Common use-cases include:

- Listing all route templates available to an office for populating a route-creation dropdown.
- Retrieving specific template details to display routing configuration in a custom dashboard.
- Synchronizing route template data with an external scheduling or dispatching system.

**Tip**
    This is a read-only endpoint. Route templates can only be created and modified through the FieldRoutes application UI.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/routeTemplate/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/routeTemplate/search HTTP/1.1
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

The following fields are returned in full Route Template records.

| Field | Type | Description |
| --- | --- | --- |
| `templateID` | int | Unique primary key of the route template. |
| `officeID` | int | The FieldRoutes office that owns this template. `-1` indicates a global template available to all offices. |
| `templateName` | string | Display name of the route template. |
| `officeDefault` | string | Whether this template is the default for the office. Typically `"1"` (yes) or `"0"` (no). |
| `visible` | string | Visibility flag. `"1"` means the template is visible in the UI; `"0"` means hidden. |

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
  "endpoint": "routeTemplate",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "routeTemplates": [
    {
      "templateID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "routeTemplates"
}}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value. |
| `404` | Route template not found for the supplied identifier. |
| `500` | Internal server error -- contact FieldRoutes support. |

## 7. Full Examples

### Example 1: Search all route templates for an office

```
## Request
POST /api/routeTemplate/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "includeData": 1,
  "officeIDs": [1]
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
  "endpoint": "routeTemplate",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "routeTemplateIDs": [101, 102],
  "propertyName": "routeTemplateIDs"
}}
```

### Example 2: Get a specific route template by ID

```
## Request
POST /api/routeTemplate/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "templateID": 10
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
  "endpoint": "routeTemplate",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "routeTemplates": [
    {
      "templateID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "routeTemplates"
}}
```

### Example 3: Search with IDs-only response (no includeData)

```
## Request
POST /api/routeTemplate/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "templateIDs": [10, 11, 12]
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
  "endpoint": "routeTemplate",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "routeTemplateIDs": [101, 102],
  "propertyName": "routeTemplateIDs"
}}
```
