---
title: "Get Data"
slug: "documents-get-data"
updated: 2026-10-16T22:30:03Z
published: 2026-10-16T22:30:03Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/documents-get-data"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get Data

## 5. Get Data

POST
    /api/document/get

Retrieves full document records by their IDs. Accepts the same filter parameters as `search`. This method also supports the special `includeDocumentLink` parameter to retrieve pre-signed S3 download URLs.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `uploadIDs` | array<int> | Yes | One or more upload IDs to retrieve. Pass as a comma-separated list or array. |
| `includeDocumentLink` | int | No | Send as `1` to include a pre-signed S3 URL in each record under the `documentLink` field. The generated link has a **15-day TTL**. When omitted or `0`, the `documentLink` field is not returned. |

**Document Link Resolution**
    The system resolves the correct S3 object path based on the internal `namingMethod` of each document:
    

- **Method 0 (Document ID):** constructs the filename from the database prefix and upload ID.
- **Method 1 (Filename):** uses the originally uploaded filename directly.
- **Method 2 (External URL):** resolves an external reference (e.g., Lob letter).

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
  "endpoint": "document",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the uploadID of the affected record
  "propertyName": "result"
}}
```
