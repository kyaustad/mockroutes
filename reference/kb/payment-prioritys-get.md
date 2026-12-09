---
title: "Get"
slug: "payment-prioritys-get"
updated: 2026-10-16T22:30:08Z
published: 2026-10-16T22:30:08Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/payment-prioritys-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/paymentPriority/get

Retrieves a single payment priority record by its ID.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `paymentPriorityID` | int | Yes | The ID of the payment priority record to retrieve. |

### Response

Returns a single record object (same shape as an entry in the `data` block of `/search`).
