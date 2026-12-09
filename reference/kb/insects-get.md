---
title: "Get"
slug: "insects-get"
updated: 2026-10-16T22:30:06Z
published: 2026-10-16T22:30:06Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/insects-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/insect/get

Retrieves one or more insect records by their IDs.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `insectIDs` | int | Yes | One or more insect IDs to retrieve. |

### Response

Returns the full insect record objects (same shape as entries in the `data` block of `/search`).
