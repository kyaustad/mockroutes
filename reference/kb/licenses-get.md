---
title: "Get"
slug: "licenses-get"
updated: 2026-10-16T22:30:06Z
published: 2026-10-16T22:30:06Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/licenses-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/license/get

Retrieves a single license record by its primary key.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `licenseID` | int | Yes | The primary key of the license record to retrieve. |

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
  "endpoint": "license",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "licenses": [
    {
      "licenseID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "licenses"
}}
```
