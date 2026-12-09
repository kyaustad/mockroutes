---
title: "Get"
slug: "doors-get"
updated: 2026-10-29T16:46:13Z
published: 2026-10-29T16:46:13Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/doors-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/door/get

Retrieves one or more door records by their IDs.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `doorIDs` | int | Yes | One or more door IDs to retrieve. |

### Response

Returns the full door record objects (same shape as entries in the `data` block of `/search`).
