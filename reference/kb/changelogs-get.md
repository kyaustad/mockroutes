---
title: "Get"
slug: "changelogs-get"
updated: 2026-10-16T22:29:57Z
published: 2026-10-16T22:29:57Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/changelogs-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/changelog/get

Retrieves one or more changelog records by their IDs. Limited to 1,000 records per request.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `changeIDs` | int\|array | Yes | The ID(s) of the changelog record(s) to retrieve. |
| `changelogIDs` | int\|array | No | Alias for `changeIDs`. Used if `changeIDs` is not provided. |
| `dataLink` | bool | No | If `1`, merge additional linked data into the response. |

### Response

Returns an array of changelog record objects (same shape as entries in the `data` block of `/search`).
