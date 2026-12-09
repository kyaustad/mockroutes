---
title: "Get (getData)"
slug: "generic-flag-assignments-get-getdata"
updated: 2026-10-16T22:30:04Z
published: 2026-10-16T22:30:04Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/generic-flag-assignments-get-getdata"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get (getData)

## 6. Get (getData)

POST
    /api/genericFlagAssignment/get

Retrieves one or more full flag assignment records by their IDs. Records are filtered to only include assignments whose parent generic flag belongs to your API credentials' office(s).

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `genericFlagAssignmentID` | int | Yes | The ID of the flag assignment record to retrieve. Multiple IDs can be supplied via the search endpoint with `includeData=1`. |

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
  "endpoint": "genericFlagAssignment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "genericFlagAssignments": [
    {
      "genericFlagAssignmentID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "genericFlagAssignments"
}}
```
