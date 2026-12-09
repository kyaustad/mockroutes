---
title: "Get"
slug: "reservice-reasons-get"
updated: 2026-10-16T22:30:10Z
published: 2026-10-16T22:30:10Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/reservice-reasons-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/reserviceReason/get

Retrieves a single reservice reason record by its ID.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `reserviceReasonID` | int | Yes | The ID of the reservice reason record to retrieve. |

### Response

Returns a single record object (same shape as an entry in the `data` block of `/search`).
