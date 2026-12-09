---
title: "Generic Flag Assignments"
slug: "generic-flag-assignments"
updated: 2026-10-16T22:29:14Z
published: 2026-10-16T22:29:14Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/generic-flag-assignments"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Generic Flag Assignments

FR
    FieldRoutes

# Generic Flag Assignments API Reference

Assign, retrieve, update, and remove generic flags on customers, appointments, subscriptions, equipment, and regions.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The **Generic Flag Assignments** API manages the relationship between *generic flags* (configurable labels/tags defined per office) and the business entities they are applied to. A flag assignment links a specific `genericFlagID` to an entity such as a customer, appointment, subscription, equipment item, or region.

Generic flags provide a flexible tagging mechanism that allows offices to categorize and filter records without modifying the core data model. Each assignment is scoped to the office that owns the underlying generic flag, ensuring multi-tenant data isolation.

Common use-cases include:

- Tagging customers with custom labels (e.g., "VIP", "Do Not Solicit", "Pet on Property") for targeted filtering and reporting.
- Flagging appointments with operational markers (e.g., "Requires Two Technicians", "Gated Community") to aid route optimization and technician preparation.
- Assigning compliance or safety flags to equipment records for regulatory tracking.
- Bulk-querying all flag assignments updated since a given date for CRM synchronization.

**Tip**
    Generic flags must be created first via the **Generic Flags** endpoint before they can be assigned to entities. Use `/api/genericFlag/search` to discover available flags for your office.
  **Office Scope**
    All flag assignment operations are scoped to the offices associated with your API credentials. You cannot assign a flag to an entity that belongs to a different office, and attempts to do so will return a validation error.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/genericFlagAssignment/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/genericFlagAssignment/search HTTP/1.1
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

The following fields are returned in full Generic Flag Assignment records. The data is sourced from the `genericFlagAssignment` table joined with `genericFlags` for office-scoped filtering.

| Field | Type | Description |
| --- | --- | --- |
| `genericFlagAssignmentID` | int | Unique primary key identifying this flag assignment. Auto-incremented on creation. |
| `genericFlagID` | int | Foreign key referencing the `genericFlags` table. Identifies which flag definition is assigned to the entity. |
| `entityID` | int | The ID of the entity to which the flag is assigned. The meaning of this ID depends on the `type` field: it may reference a customer, appointment, subscription, equipment, or region record. |
| `type` | string | The entity type code that determines how `entityID` is interpreted. One of: `CUST`, `APPT`, `SUBS`, `EQAS`, `REGN`. |
| `dateCreated` | datetime | Timestamp when the flag assignment was created (`YYYY-MM-DD HH:MM:SS`). |
| `dateUpdated` | datetime | Timestamp of the last update to this flag assignment (`YYYY-MM-DD HH:MM:SS`). |

## 10. Error Handling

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
  "requestAction": "delete",
  "endpoint": "genericFlagAssignment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```

| HTTP Status | Scenario | Example Message |
| --- | --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. | *Error! Invalid authorization keys! Missing authentication credentials.* |
| `403` | The key or token is invalid or expired. | *Error! Invalid authorization keys! Invalid authentication credentials.* |
| `403` | Your API key does not have permission to access this endpoint or the target entity's office. | *Entity 2001 does not belong to office 3.* |
| `400` | A required parameter is missing or has an invalid value. | *entityID must exist!* |
| `400` | The `entityID` is null or negative. | *entityID must exist!* |
| `404` | The specified `genericFlagAssignmentID` does not exist. | *Record not found.* |
| `500` | Internal server error (e.g., database write failure). | *Unable to create genericFlagAssignment item.* |
| `500` | Update failed due to a database error. | *Unable to update genericFlagAssignment.* |

## 11. Full Examples

  
  

### Search for all customer flag assignments

```
## Request
POST /api/genericFlagAssignment/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "type": "CUST",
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
  "endpoint": "genericFlagAssignment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "genericFlagAssignmentIDs": [101, 102],
  "propertyName": "genericFlagAssignmentIDs"
}}
```

  
  

### Find all entities with a specific flag

```
## Request
POST /api/genericFlagAssignment/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "genericFlagIDs": [5, 8]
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
  "endpoint": "genericFlagAssignment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "genericFlagAssignmentIDs": [101, 102],
  "propertyName": "genericFlagAssignmentIDs"
}}
```

  
  

### Assign a flag to a customer

```
## Request
POST /api/genericFlagAssignment/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "genericFlagID": 5,
  "entityID": 2001,
  "type": "CUST"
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
  "requestAction": "create",
  "endpoint": "genericFlagAssignment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the genericFlagAssignmentID of the affected record
  "propertyName": "result"
}}
```

  
  

### Assign a flag to an appointment

```
## Request
POST /api/genericFlagAssignment/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "genericFlagID": 12,
  "entityID": 50042,
  "type": "APPT"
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
  "requestAction": "create",
  "endpoint": "genericFlagAssignment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the genericFlagAssignmentID of the affected record
  "propertyName": "result"
}}
```

  
  

### Change the flag on an existing assignment

```
## Request
POST /api/genericFlagAssignment/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "genericFlagAssignmentID": 201,
  "genericFlagID": 7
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
  "endpoint": "genericFlagAssignment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the genericFlagAssignmentID of the affected record
  "propertyName": "result"
}}
```

  
  

### Remove a flag assignment

```
## Request
POST /api/genericFlagAssignment/delete HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "genericFlagAssignmentID": 201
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
  "requestAction": "delete",
  "endpoint": "genericFlagAssignment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```

  
  

### Incremental sync (fetch recently updated assignments)

```
## Request -- fetch assignments updated since March 1, 2026
POST /api/genericFlagAssignment/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "dateUpdated": "2026-03-01",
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
  "endpoint": "genericFlagAssignment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "genericFlagAssignmentIDs": [101, 102],
  "propertyName": "genericFlagAssignmentIDs"
}}
```
