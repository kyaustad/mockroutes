---
title: "Create"
slug: "skills-create"
updated: 2026-10-16T22:30:12Z
published: 2026-10-16T22:30:12Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/skills-create"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create

## 6. Create

POST
    /api/skill/create

Creates a new skill record. Returns the newly created `skillID`. If `serviceIDs` or `productIDs` are provided, the corresponding associations are saved in the `skillsServiceTypes` and `skillsAddOns` join tables.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `name` | string | Yes | Name of the skill (e.g. "Termite Treatment", "Rodent Control"). |
| `officeID` | int | Yes | The office this skill is specific to. Pass `-1` to make the skill available to all offices. Defaults to `-1` if not provided. |
| `visible` | int | Yes | Skill visibility: `1` = visible in selection UIs, `0` = hidden. Defaults to `0` (hidden) if not provided. |
| `serviceIDs` | array<int> | No | Array of service type IDs to associate with this skill. Used for routing technicians to appropriate service appointments. |
| `productIDs` | array<int> | No | Array of product (add-on) IDs to associate with this skill. |

### Business Rules

- If `officeID` is omitted, it defaults to `-1` (all offices).
- If `visible` is omitted, it defaults to `0` (hidden).
- The `serviceIDs` and `productIDs` associations are only saved when the respective parameter is present in the request.

### Response

```
{
  "params": { /* echoed request parameters */ },
  "tokenUsage": { "requestsReadToday": "1", ... },
  "tokenLimits": {
    "limitReadRequestsPerMinute": 60,
    "limitReadRequestsPerDay": 3000,
    "limitWriteRequestsPerMinute": 60,
    "limitWriteRequestsPerDay": 3000
  },
  "requestAction": "create",
  "endpoint": "skill",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the skillID of the affected record
  "propertyName": "result"
}}
```
