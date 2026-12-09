---
title: "Get"
slug: "gl-accounts-get"
updated: 2026-10-16T22:30:04Z
published: 2026-10-16T22:30:04Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/gl-accounts-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/glAccount/get

Retrieves one or more GL account records by their IDs.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `glAccountIDs` | int | Yes | One or more GL account IDs to retrieve. |

### Response

Returns the full GL account record objects (same shape as entries in the `data` block of `/search`).
