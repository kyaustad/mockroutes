---
title: "Get"
slug: "chemical-uses-get"
updated: 2026-10-16T22:29:57Z
published: 2026-10-16T22:29:57Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/chemical-uses-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/chemicalUse/get

Retrieves one or more full chemical use records by their IDs. Returns up to **1,000 records** per request. The response shape matches the `data` block in the `/search` response when `includeData=1`.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `chemicalUseIDs` | int\|array | Yes | The ID(s) of the chemical use records to retrieve. Accepts a single integer or a comma-separated list. Maximum 1,000 IDs per request. |

**Office Scoping**
    Results are automatically filtered to offices accessible by your API credentials. If you request an ID belonging to a different office, it will be silently excluded from the response.
  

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
  "endpoint": "chemicalUse",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "chemicalUses": [
    {
      "chemicalUseID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "chemicalUses"
}}
```
