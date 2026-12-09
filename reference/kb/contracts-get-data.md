---
title: "Get Data"
slug: "contracts-get-data"
updated: 2026-10-16T22:29:59Z
published: 2026-10-16T22:29:59Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/contracts-get-data"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get Data

## 5. Get Data

POST
    /api/contract/get

Retrieves full contract records by their IDs. This endpoint supports an additional parameter to include authenticated download links for signed contract PDFs stored on Amazon S3.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `contractIDs` | int\|array | Yes | One or more contract IDs to retrieve. Accepts a single ID or comma-separated list. |
| `includeDocumentLink` | int | No | Send as `1` to include a pre-signed S3 URL for each contract's PDF document. The link has a **15-day TTL**. Only returns a URL for contracts in `COMPLETED` or `LEGACY` state; unsigned contracts return `null`. |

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
  "endpoint": "contract",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "contracts": [
    {
      "contractID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "contracts"
}}
```

**Document Link Availability**
    The `documentLink` field is only populated for contracts with `documentState` of `COMPLETED` or `LEGACY`. For contracts still in `WIP` state, the field returns `null` because no signed PDF exists yet.
