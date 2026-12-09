---
title: "Get"
slug: "service-plan-rounds-get"
updated: 2026-10-16T22:30:10Z
published: 2026-10-16T22:30:10Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/service-plan-rounds-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/servicePlanRound/get

Retrieves one or more service plan round records by subscription ID. Returns the full subscription record with round-specific fields.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `subscriptionID` | int | Yes | The subscription ID of the service plan round to retrieve. |

### Response

Returns a single record object with all subscription and round-specific fields.
