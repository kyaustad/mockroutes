---
title: "Get"
slug: "notes-get"
updated: 2026-10-16T22:30:06Z
published: 2026-10-16T22:30:06Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/notes-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/note/get

Retrieves one or more full note records by their IDs. The response includes all fields from the data model, including computed fields like `customerName`, `employeeName`, `cancellationReason` (text), and email tracking metrics.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `noteID` | int | Yes | The ID (or IDs) of the note(s) to retrieve. |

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
  "endpoint": "note",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "notes": [
    {
      "noteID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "notes"
}}
```
