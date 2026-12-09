---
title: "Get (getData)"
slug: "diagrams-get-getdata"
updated: 2026-10-16T22:30:03Z
published: 2026-10-16T22:30:03Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/diagrams-get-getdata"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get (getData)

## 5. Get (getData)

POST
    /api/diagram/get

Retrieves one or more full diagram records by their IDs. The `diagramObject` field is automatically JSON-decoded into a structured object, making it ready for rendering without additional client-side parsing.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `diagramIDs` | int / array | Yes | One or more diagram IDs to retrieve. Pass a single value or a comma-separated list. |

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
  "endpoint": "diagram",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "diagrams": [
    {
      "diagramID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "diagrams"
}}
```

**JSON Decoding**
    The `diagramObject` field is stored as a JSON string in the database. The `getData` method automatically decodes it into a native object/array. If decoding fails (e.g., malformed JSON), the original string value is returned instead.
