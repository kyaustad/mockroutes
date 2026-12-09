---
title: "Get"
slug: "chemicals-get"
updated: 2026-10-16T22:29:59Z
published: 2026-10-16T22:29:59Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/chemicals-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/chemical/get

Retrieves one or more chemical records by their IDs. Returns full record data including the nested `targetIssues` array and `activeIngredients` array for each chemical.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `chemicalIDs` | int \| array<int> | Yes | One or more chemical IDs to retrieve. Accepts a single integer or an array of integers. |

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
  "endpoint": "chemical",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "chemicals": [
    {
      "chemicalID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "chemicals"
}}
```

**Target Issues**
    The `targetIssues` array contains integer IDs referencing pest/insect records. Use the **Insects** API endpoint (`/api/insect/search`) to resolve these IDs to pest names and descriptions.
