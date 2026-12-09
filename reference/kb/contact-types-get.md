---
title: "Get"
slug: "contact-types-get"
updated: 2026-10-16T22:29:59Z
published: 2026-10-16T22:29:59Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/contact-types-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/contactType/get

Retrieves one or more contact type records by their IDs, including nested category assignments. Results are scoped to the authenticated office plus global (`officeID = -1`) records. Limited to 1,000 records per request.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `contactTypeID` | int | Yes | The ID of the contact type to retrieve. May also accept multiple IDs from a prior search call. |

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
  "endpoint": "contactType",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "contactTypes": [
    {
      "contactTypeID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "contactTypes"
}}
```
