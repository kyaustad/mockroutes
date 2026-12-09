---
title: "Get"
slug: "conditions-get"
updated: 2026-10-16T22:29:59Z
published: 2026-10-16T22:29:59Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/conditions-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/condition/get

Retrieves a single condition record by ID.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `conditionID` | int | Yes | Primary key of the condition to retrieve. Must belong to an office associated with your API credentials. |
| `includeRecommendedServices` | bool | No | If `1`, nest the condition's list of recommended services as `recommendedServices`. Unlike on `search`, this works directly here — no `includeData` flag needed. |

### Response

Returns a single condition record using the same shape as entries in the `conditions` array of `/search`.
