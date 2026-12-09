---
title: "Insects"
slug: "insects"
updated: 2026-10-16T22:29:19Z
published: 2026-10-16T22:29:19Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/insects"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Insects

FR
    FieldRoutes

# Insects API Reference

Retrieve and search pest/insect reference records used for service documentation, customer reporting, and educational content.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Insects API provides read-only access to the pest/insect reference library within the FieldRoutes platform. Each insect record contains identification details, family classification, threat level, fun facts, and educational content that can be used in customer-facing reports and technician reference materials.

Common use-cases include:

- Populating a pest identification library in a customer portal or mobile app.
- Including insect details in service reports and inspection documents sent to customers.
- Building a technician reference tool with threat levels, identification tips, and images.

**Tip**
    Insects with `officeID = -1` are system-level records shared across all offices. Use the `visible` filter to retrieve only active pest entries displayed in the UI.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/insect/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/insect/search HTTP/1.1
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

The following fields are returned in full Insect records.

| Field | Type | Description |
| --- | --- | --- |
| `insectID` | int | Unique primary key for the insect record. |
| `officeID` | int | The office this insect record belongs to. `-1` indicates a system-level record shared across all offices. |
| `name` | string | Common name of the insect/pest. |
| `family` | string | Taxonomic family classification of the insect. |
| `threat` | string | Threat level or category (e.g., low, moderate, high). |
| `fact` | string | A key fact about the insect for quick reference. |
| `about1` | string | First section of descriptive content about the insect. |
| `about2` | string | Second section of descriptive content about the insect. |
| `aboutBlurb` | string | Short summary blurb about the insect. |
| `funFacts` | string | Fun facts or interesting trivia about the insect. |
| `factBlurb` | string | Short blurb summarizing key facts. |
| `image` | string | URL or file reference for the insect image. |
| `visible` | int | Visibility flag: `1` = visible in the UI, `0` = hidden. |
| `system` | int | System flag: `1` = system-provided record, `0` = user-created. |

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
  "endpoint": "insect",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "insectIDs": [101, 102],
  "propertyName": "insectIDs"
}}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "insectIDsNoDataExported": [],
  "insects": [
    {
      "insectID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "insects"
}}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value. |
| `404` | No insect record found for the supplied identifier. |
| `500` | Internal server error — contact FieldRoutes support. |

## 7. Full Examples

### Example 1: Search All Visible Insects

```
## Request
POST /api/insect/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "visible": "1",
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
  "endpoint": "insect",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "insectIDs": [101, 102],
  "propertyName": "insectIDs"
}}
```

### Example 2: Get a Specific Insect by ID

```
## Request
POST /api/insect/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "insectIDs": "1"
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
  "endpoint": "insect",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "insects": [
    {
      "insectID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "insects"
}}
```

### Example 3: Search Insects by Office

```
## Request — Find all insects configured for a specific office
POST /api/insect/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "officeIDs": "1"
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
  "endpoint": "insect",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "insectIDs": [101, 102],
  "propertyName": "insectIDs"
}}
```
