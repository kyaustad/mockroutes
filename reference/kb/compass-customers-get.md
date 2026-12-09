---
title: "Get"
slug: "compass-customers-get"
updated: 2026-10-16T22:29:59Z
published: 2026-10-16T22:29:59Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/compass-customers-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/compassCustomer/get

Retrieves one or more compass customer records by their IDs. Limited to 1,000 records per request. Results include lead source attribution data.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `customerIDs` | int\|array | Yes | The ID(s) of the customer record(s) to retrieve. |
| `dataLink` | bool | No | If `1`, merge additional linked data into the response. |

### Response

Returns an array of compass customer record objects (same shape as entries in the `data` block of `/search`), enriched with `leadSource` attribution.
