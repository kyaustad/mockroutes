---
title: "Get"
slug: "forms-get"
updated: 2026-10-16T22:30:04Z
published: 2026-10-16T22:30:04Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/forms-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/form/get

Retrieves one or more form records by their IDs.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `contractIDs` | int | Yes | One or more contract IDs to retrieve. Alternatively, `formIDs` may be used as an alias. |
| `includeDocumentLink` | int | No | Send as `1` to retrieve a pre-signed AWS S3 link for the PDF document. The link has a 15-day TTL. Only available for `COMPLETED` or `LEGACY` documents. |

### Response

Returns the full form record objects (same shape as entries in the `data` block of `/search`).
