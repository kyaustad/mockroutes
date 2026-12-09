---
title: "Get"
slug: "route-templates-get"
updated: 2026-10-16T22:30:10Z
published: 2026-10-16T22:30:10Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/route-templates-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/routeTemplate/get

Retrieves one or more route template records by their IDs.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `templateID` | int | Yes | The ID of the route template to retrieve. |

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
