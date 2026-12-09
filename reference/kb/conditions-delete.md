---
title: "Delete"
slug: "conditions-delete"
updated: 2026-10-16T22:29:59Z
published: 2026-10-16T22:29:59Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/conditions-delete"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Delete

## 8. Delete

POST
    /api/condition/delete

Permanently removes a condition.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `conditionID` | int | Yes | Primary key of the condition to delete. |

**Irreversible**
    Delete operations cannot be undone. Verify the target record before calling this endpoint.
  

### Response

```
{
  "success": true,
  "result":  true
}
```
