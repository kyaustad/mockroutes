---
title: "Get Data"
slug: "generic-flags-get-data"
updated: 2026-10-16T22:30:04Z
published: 2026-10-16T22:30:04Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/generic-flags-get-data"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get Data

## 5. Get Data

POST
    /api/genericFlag/get

Retrieves full records for one or more generic flags by their IDs. Results are scoped to the requesting user's available offices, and global flags (`officeID = -1`) are always included.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `genericFlagIDs` | array<int> | Yes | One or more generic flag IDs to retrieve. |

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
  "endpoint": "genericFlag",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "genericFlags": [
    {
      "genericFlagID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "genericFlags"
}}
```
