---
title: "Get"
slug: "locations-get"
updated: 2026-10-16T22:30:06Z
published: 2026-10-16T22:30:06Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/locations-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/location/get

Retrieves a single location record by its ID.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `locationID` | int | Yes | The ID of the location record to retrieve. |

### Response

Returns a single record object (same shape as an entry in the `data` block of `/search`).
