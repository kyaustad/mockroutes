---
title: "Get"
slug: "welcome-checklists-get"
updated: 2026-10-16T22:30:16Z
published: 2026-10-16T22:30:16Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/welcome-checklists-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/welcomeChecklist/get

Retrieves one or more Welcome Checklist records by their appointment IDs. Limited to 1,000 records per request.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `appointmentIDs` | int\|array | Yes | The appointment ID(s) whose Welcome Checklist(s) should be retrieved (primary key). |

### Response

Returns an array of Welcome Checklist record objects (same shape as entries in the `welcomeChecklists` block of `/search`).
