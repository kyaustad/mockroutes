---
title: "Get"
slug: "ticket-items-get"
updated: 2026-10-16T22:30:14Z
published: 2026-10-16T22:30:14Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/ticket-items-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/ticketItem/get

Retrieves one or more ticket item records by their IDs.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `itemID` | int | Yes | The ID of the ticket item to retrieve. |

### Response

Returns a single record object (same shape as an entry in the `data` block of `/search`).
