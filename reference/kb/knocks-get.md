---
title: "Get"
slug: "knocks-get"
updated: 2026-10-29T16:47:20Z
published: 2026-10-29T16:47:20Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/knocks-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/knock/get

Retrieves a single knock record by its ID.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `knockID` | int | Yes | The ID of the knock record to retrieve. |

### Response

Returns a single record object (same shape as an entry in the `data` block of `/search`).
