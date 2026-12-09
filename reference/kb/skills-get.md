---
title: "Get"
slug: "skills-get"
updated: 2026-10-16T22:30:12Z
published: 2026-10-16T22:30:12Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/skills-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/skill/get

Retrieves one or more skill records by their IDs. Returns full data including associated service type and product IDs. Results are scoped to the authenticated office plus any global skills (`officeID = -1`).

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `skillID` | int | Yes | The ID of the skill to retrieve. |

### Response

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
  "endpoint": "skill",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "skills": [
    {
      "skillID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "skills"
}}
```
