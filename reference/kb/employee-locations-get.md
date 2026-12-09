---
title: "Get"
slug: "employee-locations-get"
updated: 2026-10-16T22:30:03Z
published: 2026-10-16T22:30:03Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/employee-locations-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/employeeLocation/get

Retrieves one or more employee location records by their IDs.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `locationIDs` | int | Yes | One or more location IDs to retrieve. Alternatively, `employeeLocationIDs` may be used as an alias. |

### Response

Returns the full location record objects (same shape as entries in the `data` block of `/search`).
