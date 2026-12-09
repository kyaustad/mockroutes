---
title: "Get"
slug: "access-controls-get"
updated: 2026-10-16T22:29:56Z
published: 2026-10-16T22:29:56Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/access-controls-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/accessControl/get

Retrieves a single access control record by employee ID.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `employeeID` | int | Yes | The employee ID whose access control record to retrieve. |

### Response

Returns a single record object (same shape as an entry in the `data` block of `/search`).
