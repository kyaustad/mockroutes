---
title: "Get"
slug: "applied-payments-get"
updated: 2026-10-16T22:29:56Z
published: 2026-10-16T22:29:56Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/applied-payments-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/appliedPayment/get

Retrieves a single applied payment record by ID.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `appliedPaymentID` | int | Yes | The ID of the applied payment record to retrieve. |

### Response

Returns a single record object (same shape as an entry in the `data` block of `/search`).
