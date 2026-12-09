---
title: "Skills"
slug: "skills"
updated: 2026-10-16T22:29:42Z
published: 2026-10-16T22:29:42Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/skills"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Skills

FR
    FieldRoutes

# Skills API Reference

Search, retrieve, create, and update technician skills and their associated service types and products.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Skills API manages **technician skills** within FieldRoutes. Skills are configurable tags that can be assigned to technicians to indicate their qualifications and capabilities. Each skill can optionally be linked to specific **service types** and **products (add-ons)**, enabling intelligent routing and scheduling based on technician expertise.

Skills can be scoped to a specific office or made globally available to all offices by setting `officeID` to `-1`.

Common use-cases include:

- Listing all skills for an office to display in a technician configuration screen.
- Creating a new skill and associating it with specific service types for routing purposes.
- Updating an existing skill to add or remove linked products and service types.

**Tip**
    Use the `includeData` parameter on the `/search` endpoint to retrieve full skill records (including linked service type and product IDs) in a single request, avoiding extra round-trips.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/skill/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/skill/search HTTP/1.1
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

The following fields are returned in full Skill records. The data is sourced from the `skills` table with LEFT JOINs to `skillsServiceTypes` and `skillsAddOns` for associated service type and product IDs.

| Field | Type | Description |
| --- | --- | --- |
| `skillID` | int | Unique primary key identifying the skill. |
| `name` | string | Display name of the skill (e.g. "Termite Treatment", "Lawn Care Specialist"). |
| `officeID` | int | The office this skill belongs to. `-1` indicates the skill is available to all offices. |
| `visible` | int | Skill visibility flag. `1` = visible, `0` = hidden. Hidden skills are not shown in selection UIs but remain assigned to technicians. |
| `serviceIDs` | array<int> | Array of service type IDs associated with this skill. Derived from the `skillsServiceTypes` join table. Empty array if no service types are linked. |
| `productIDs` | array<int> | Array of product (add-on) IDs associated with this skill. Derived from the `skillsAddOns` join table. Empty array if no products are linked. |

**Related Tables**
    Skills are linked to service types via the `skillsServiceTypes` table and to products via the `skillsAddOns` table. When retrieving data, these associations are returned as comma-separated ID lists that are parsed into integer arrays.
  

## 8. Error Handling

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
  "endpoint": "skill",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the skillID of the affected record
  "propertyName": "result"
}}
```

Business-logic rejections (e.g. validation failures) return HTTP `200` with `success: false` and a `message` field. Always check the `success` flag, not only the HTTP status.

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value (e.g. `name` not provided on create, non-numeric `skillID`). |
| `404` | No skill found for the supplied `skillID`. |
| `200` + `success:false` | Business rule violation — see the `message` or `error` field for details. |
| `500` | Internal server error — contact FieldRoutes support. |

### Common Validation Errors

| Condition | Message |
| --- | --- |
| Missing required `name` on create | "Missing required parameter: name" |
| Missing required `officeID` on create | "Missing required parameter: officeID" |
| Missing required `visible` on create | "Missing required parameter: visible" |
| Updating a skill from another office | "Skill {skillID} does not belong to office {officeID}." |
| Invalid `skillID` on update | "Skill {skillID} does not belong to office {officeID}." |

## 9. Full Examples

### Example 1: Search All Skills for an Office

```
## Request
POST /api/skill/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "officeIDs": 3,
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
  "endpoint": "skill",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "skillIDs": [101, 102],
  "propertyName": "skillIDs"
}}
```

### Example 2: Get a Single Skill

```
## Request
POST /api/skill/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "skillID": 1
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
  "endpoint": "skill",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "skills": [
    {
      "skillID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "skills"
}}
```

### Example 3: Create a New Skill with Service Types

```
## Request
POST /api/skill/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "name": "Rodent Control",
  "officeID": 3,
  "visible": 1,
  "serviceIDs": [14, 22],
  "productIDs": [5]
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
  "endpoint": "skill",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the skillID of the affected record
  "propertyName": "result"
}}
```

### Example 4: Create a Global Hidden Skill

```
## Request
POST /api/skill/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "name": "Fumigation Certified",
  "officeID": -1,
  "visible": 0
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
  "endpoint": "skill",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the skillID of the affected record
  "propertyName": "result"
}}
```

### Example 5: Update a Skill's Name and Associations

```
## Request
POST /api/skill/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "skillID": 42,
  "name": "Rodent %26 Wildlife Control",
  "serviceIDs": [14, 22, 30]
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
  "endpoint": "skill",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the skillID of the affected record
  "propertyName": "result"
}}
```

### Example 6: Make a Skill Visible

```
## Request
POST /api/skill/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "skillID": 43,
  "visible": 1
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
  "endpoint": "skill",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the skillID of the affected record
  "propertyName": "result"
}}
```
