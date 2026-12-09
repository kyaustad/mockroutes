---
title: "Get"
slug: "cancellation-reasons-get"
updated: 2026-10-16T22:29:57Z
published: 2026-10-16T22:29:57Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/cancellation-reasons-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/cancellationReason/get

Retrieves one or more cancellation reason records by their IDs. This endpoint is used to fetch full record data for specific reason IDs, typically those obtained from a prior `/search` call.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `reasonIDs` | int \| int[] | Yes | One or more cancellation reason IDs to retrieve. Accepts a single integer or an array of integers. |

### Response

Returns an array of cancellation reason objects keyed by `reasonID`. Each object has the same shape as an entry in the `data` block of the `/search` response. Results are limited to 1,000 records and scoped to the authenticated user's office plus global reasons.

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
  "endpoint": "cancellationReason",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "cancellationReasonIDs": [101, 102],
  "propertyName": "cancellationReasonIDs"
}}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "cancellationReasonIDsNoDataExported": [],
  "cancellationReasons": [
    {
      "reasonID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "cancellationReasons"
}}
```
