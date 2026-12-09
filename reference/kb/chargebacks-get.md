---
title: "Get"
slug: "chargebacks-get"
updated: 2026-10-16T22:29:57Z
published: 2026-10-16T22:29:57Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/chargebacks-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/chargeback/get

Retrieves one or more chargeback records by their IDs. Limited to 1,000 records per request.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `gatewayChargebackIDs` | int\|array | Yes | The ID(s) of the chargeback record(s) to retrieve. |

### Response

Returns an array of chargeback record objects (same shape as entries in the `data` block of `/search`).
