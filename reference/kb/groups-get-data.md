---
title: "Get Data"
slug: "groups-get-data"
updated: 2026-10-16T22:30:06Z
published: 2026-10-16T22:30:06Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/groups-get-data"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get Data

## 5. Get Data

POST
    /api/group/get

Retrieves full records for one or more groups by their IDs. Results are scoped to offices accessible by your API credentials and limited to 1,000 rows. The response is keyed by `groupID`.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `groupID` | int \| int[] | Yes | The ID (or array of IDs) of the group(s) to retrieve. |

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
  "endpoint": "group",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "groups": [
    {
      "groupID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "groups"
}}
```
