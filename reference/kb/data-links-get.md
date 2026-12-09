---
title: "Get"
slug: "data-links-get"
updated: 2026-10-16T22:30:01Z
published: 2026-10-16T22:30:01Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/data-links-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/dataLink/get

Retrieves one or more data link records by their IDs. Pass a list of `dataLinkID` values obtained from the search endpoint. Records are filtered by the office(s) associated with your API credentials.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `dataLinkID` | int | Yes | The ID (or IDs) of the data link record(s) to retrieve. |

### Response

Returns the full data link record(s) matching the supplied ID(s), with the same field structure as the `data` block in the search response.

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
  "endpoint": "dataLink",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "dataLinks": [
    {
      "dataLinkID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "dataLinks"
}}
```
