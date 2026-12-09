---
title: "Collection Stages"
slug: "collection-stages"
updated: 2026-10-16T22:28:53Z
published: 2026-10-16T22:28:53Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/collection-stages"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Collection Stages

FR
    FieldRoutes

# Collection Stages API Reference

Search, retrieve, and update collection stages used to manage customer payment collection workflows.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Collection Stages API provides access to the **collection stage** records within FieldRoutes. Collection stages define the sequential steps in the accounts-receivable collection workflow — from initial notice through escalation to final resolution. Each stage is stored in the `stages` table with a `stageType` of `COLLECTION`.

Common use-cases include:

- Retrieving the list of collection stages configured for an office to populate dropdown menus or workflow UIs.
- Updating the display description, sequence order, or visibility of a collection stage.
- Synchronizing collection stage data with an external collections or accounting system.

**Read & Update Only**
    This endpoint supports `search`, `getData` (get), and `update` operations. There is no `create` or `delete` method — collection stages are managed through the FieldRoutes administration interface.
  **Scope Filter**
    All queries automatically filter to `stageType = 'COLLECTION'`. Stages of other types (e.g., service stages) are never returned by this endpoint.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/collectionStage/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/collectionStage/search HTTP/1.1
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

The following fields are returned in full Collection Stage records. All records are sourced from the `stages` table filtered to `stageType = 'COLLECTION'`.

| Field | Type | Description |
| --- | --- | --- |
| `stageID` | int | Unique primary key identifying the collection stage. |
| `officeID` | int | The FieldRoutes office that owns this collection stage. This is the owning office; it is not used as a deleted-customer or global marker. |
| `description` | string | Human-readable label for the collection stage (e.g., "30 Day Notice", "Sent to Collections"). |
| `sequence` | int | Integer defining the display and processing order of stages. Lower numbers appear first. |
| `visible` | int | Visibility flag. `1` = visible in the UI, `0` = hidden. Hidden stages are still returned by the API but are not shown in standard FieldRoutes interfaces. |

## 7. Error Handling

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
  "endpoint": "collectionStage",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the stageID of the affected record
  "propertyName": "result"
}}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access the Collection Stages endpoint. |
| `400` | A required parameter is missing or has an invalid value (e.g., non-integer `stageID`). |
| `404` | No collection stage found for the supplied `stageID`, or the stage belongs to an inaccessible office. |
| `500` | Internal server error — e.g., database failure during update. The error message *"Unable to update collection stage"* indicates a write failure. Contact FieldRoutes support. |

**Validation Errors**
    When calling the `update` method, the request parameters are validated against the declared header schema. If `stageID` is missing or any parameter fails type validation, a `400` error is returned before any database operation is attempted.
  

## 8. Full Examples

### Example 1: Search for All Collection Stages in an Office

```
## Request
POST /api/collectionStage/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "officeID": "1",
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
  "endpoint": "collectionStage",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "collectionStageIDs": [101, 102],
  "propertyName": "collectionStageIDs"
}}
```

### Example 2: Search by Specific Stage IDs (IDs Only)

```
## Request
POST /api/collectionStage/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "stageIDs": ["101", "103"]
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
  "endpoint": "collectionStage",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "collectionStageIDs": [101, 102],
  "propertyName": "collectionStageIDs"
}}
```

### Example 3: Get a Single Collection Stage

```
## Request
POST /api/collectionStage/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "stageID": "101"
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
  "endpoint": "collectionStage",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "collectionStages": [
    {
      "stageID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "collectionStages"
}}
```

### Example 4: Update a Collection Stage Description and Visibility

```
## Request
POST /api/collectionStage/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "stageID": "102",
  "description": "Past Due - 60 Days",
  "visible": "0"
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
  "endpoint": "collectionStage",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the stageID of the affected record
  "propertyName": "result"
}}
```

### Example 5: Reorder Collection Stages

```
## Request — update stage 103 to appear before stage 102
POST /api/collectionStage/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "stageID": "103",
  "sequence": "1"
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
  "endpoint": "collectionStage",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the stageID of the affected record
  "propertyName": "result"
}}
```

### Example 6: Error Response — Missing Required Parameter

```
## Request — stageID omitted
POST /api/collectionStage/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "description": "New Stage Name"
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
  "endpoint": "collectionStage",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the stageID of the affected record
  "propertyName": "result"
}}
```
