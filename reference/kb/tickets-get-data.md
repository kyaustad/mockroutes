---
title: "Get Data"
slug: "tickets-get-data"
updated: 2026-10-16T22:30:14Z
published: 2026-10-16T22:30:14Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/tickets-get-data"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get Data

## 5. Get Data

POST
    /api/ticket/get

Retrieves full ticket records by their IDs, including nested line-item add-ons. Returns up to **1,000 records** per request.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `ticketIDs` | int\|int[] | Yes | One or more ticket IDs to retrieve. Accepts a single ID or an array of IDs. |
| `dataLink` | bool | No | If `1`, includes data-link references to related entities in the response for cross-entity navigation. |

### Response

Returns an array of full ticket records. Each record includes all Data Model fields plus a nested `items` array containing the ticket’s line-item add-ons.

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
  "endpoint": "ticket",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "tickets": [
    {
      "ticketID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "tickets"
}}
```
