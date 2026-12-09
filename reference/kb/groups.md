---
title: "Groups"
slug: "groups"
updated: 2026-10-16T22:29:18Z
published: 2026-10-16T22:29:18Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/groups"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Groups

FR
    FieldRoutes

# Groups API Reference

Search, retrieve, create, and update scheduling groups used to organize daily route stops.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The **Groups API** manages scheduling groups within the FieldRoutes platform. A group represents a collection of route stops assigned to a specific day and typically created from a service template. Groups are the primary organizational unit that technicians use to view and complete their daily route assignments.

Each group belongs to a specific day (via `dayID`) and is associated with an office through that day record. Groups inherit default settings from the template they are created from, including notification preferences, buffer times between appointments, and the group title.

Common use-cases include:

- Searching for all groups on a specific date to display the daily route schedule for dispatchers.
- Creating new route groups from a template when building out the next day's schedule.
- Updating a group's title to reflect a custom route name for a technician.
- Retrieving group details to populate scheduling dashboards and reporting tools.

**Tip**
    Groups are tightly coupled to the **Days** and **Templates** entities. When creating a group, the system automatically resolves or creates the corresponding day record. Use the `templateID` from your office's template configuration to ensure correct default settings.
  **Global vs. Office-Specific Records**
    A record with `officeID = -1` is global and available to all offices rather than belonging to a single office. Office-specific records are visible only to their owning office. When querying, filter by `officeIDs` to retrieve the correct set for your context.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/group/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/group/search HTTP/1.1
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

The following fields are returned in full Group records when using `getData` or `search` with `includeData=1`.

| Field | Type | Description |
| --- | --- | --- |
| `groupID` | int | Unique primary key identifying the group. |
| `templateID` | int | The template this group was created from. Templates define default notification settings, buffer times, and naming conventions. Immutable after creation. |
| `dateUpdated` | datetime | Timestamp of the last update to this group record. |

**Note**
    The data model returned by the API is a projection of the underlying `groups` table joined with the `days` table. Additional fields such as `dayID`, `title`, `sendNotifications`, and `buffer` are stored on the group record but are managed internally during create and update operations.
  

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
  "endpoint": "group",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the groupID of the affected record
  "propertyName": "result"
}}
```

Business-logic rejections (e.g. ownership validation failures) return HTTP `200` with `success: false` and an `error` or `message` field. Always check the `success` flag, not only the HTTP status.

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value (e.g. non-numeric ID, invalid date format). |
| `404` | No group found for the supplied identifier. |
| `200` + `success:false` | Business rule violation — see the `error` field for details. |
| `500` | Internal server error — contact FieldRoutes support. |

### Common Validation Errors

| Condition | Message |
| --- | --- |
| Template does not belong to the authenticated office | `"Template {templateID} does not belong to office {officeID}."` |
| Group does not belong to the authenticated office | `"Group {groupID} does not belong to office {officeID}."` |
| Title exceeds maximum length | `"Title exceeds the 30 character limit."` |
| Invalid date format | `"Invalid date format. Expected YYYY-MM-DD."` |

## 9. Full Examples

### Example 1: Search Groups by Date

```
## Request
POST /api/group/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "date": "2026-04-06"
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
  "endpoint": "group",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "groupIDs": [101, 102],
  "propertyName": "groupIDs"
}}
```

### Example 2: Search Groups with Full Data

```
## Request
POST /api/group/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "officeIDs": 3,
  "date": "2026-04-06",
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
  "endpoint": "group",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "groupIDs": [101, 102],
  "propertyName": "groupIDs"
}}
```

### Example 3: Get Group Details

```
## Request
POST /api/group/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "groupID": 101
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
  "endpoint": "group",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "groups": [
    {
      "groupID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "groups"
}}
```

### Example 4: Create a New Group

```
## Request
POST /api/group/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "date": "2026-04-07",
  "templateID": 5,
  "title": "Morning Route A"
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
  "endpoint": "group",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the groupID of the affected record
  "propertyName": "result"
}}
```

### Example 5: Create a Group with Template Default Title

```
## Request — omit title to use the template name
POST /api/group/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "date": "2026-04-07",
  "templateID": 5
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
  "endpoint": "group",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the groupID of the affected record
  "propertyName": "result"
}}
```

### Example 6: Update a Group Title

```
## Request
POST /api/group/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "groupID": 204,
  "title": "Afternoon Route B"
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
  "endpoint": "group",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the groupID of the affected record
  "propertyName": "result"
}}
```

### Example 7: Delta Sync — Find Recently Updated Groups

```
## Request — find groups updated since a specific date
POST /api/group/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "dateUpdated": "2026-04-01",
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
  "endpoint": "group",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "groupIDs": [101, 102],
  "propertyName": "groupIDs"
}}
```
