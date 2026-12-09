---
title: "Get (getData)"
slug: "customer-sources-get-getdata"
updated: 2026-10-16T22:30:01Z
published: 2026-10-16T22:30:01Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/customer-sources-get-getdata"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get (getData)

## 5. Get (getData)

POST
    /api/customerSource/get

Retrieves full records for one or more customer sources by their IDs. This is the companion call to `search` — use it to fetch data for IDs returned in `idsNoDataExported` or when you already know the specific source IDs you need.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `sourceIDs` | int \| array | Yes | One or more source IDs to retrieve. Accepts a single integer or an array of integers. |

**Data Limit**
    The `getData` response is limited to **1,000 records** per request. If you need to retrieve more, batch your `sourceIDs` across multiple calls.
  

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
  "endpoint": "customerSource",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "customerSources": [
    {
      "sourceID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "customerSources"
}}
```

### Business Rules

- Results are scoped to the offices associated with your API credentials, including global sources (`officeID = -1`).
- If a requested `sourceID` does not exist or belongs to an office outside your access scope, it is silently omitted from the response.
- Records are returned keyed by `sourceID` and ordered by `sourceID ASC`.
- Results are grouped by `sourceID`, ensuring one record per source even if the underlying data has duplicate references.
