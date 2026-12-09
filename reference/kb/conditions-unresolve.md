---
title: "Unresolve"
slug: "conditions-unresolve"
updated: 2026-10-16T22:29:59Z
published: 2026-10-16T22:29:59Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/conditions-unresolve"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Unresolve

## 9. Unresolve

POST
    /api/condition/unresolve

Re-opens a previously resolved condition. Use this when a resolution was recorded in error, or when the underlying issue has recurred and must be tracked again.

**When to Use**
    Prefer `unresolve` over `update` with `resolved=0` when you want a dedicated, auditable action. Both paths clear the resolution state, but a dedicated endpoint reads more intentionally in downstream audit trails.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `conditionID` | int | Yes | Primary key of the condition to unresolve. |

### Response

```
{
  "success": true,
  "result":  true
}
```
