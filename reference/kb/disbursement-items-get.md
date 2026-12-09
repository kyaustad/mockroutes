---
title: "Get"
slug: "disbursement-items-get"
updated: 2026-10-16T22:30:03Z
published: 2026-10-16T22:30:03Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/disbursement-items-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/disbursementItem/get

Retrieves one or more disbursement item records by their IDs. Limited to 1,000 records per request.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `gatewayDisbursementEntryIDs` | int\|array | Yes | The ID(s) of the disbursement item record(s) to retrieve. |

### Response

Returns an array of disbursement item record objects (same shape as entries in the `data` block of `/search`).
