---
title: "Update"
slug: "skills-update"
updated: 2026-10-16T22:30:12Z
published: 2026-10-16T22:30:12Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/skills-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 7. Update

POST
    /api/skill/update

Modifies an existing skill record. Pass only the fields you wish to change along with the required `skillID`. All fields from the create endpoint are accepted but are optional for updates.

**Office Ownership Validation**
    The endpoint verifies that the skill identified by `skillID` belongs to one of the offices associated with your API credentials. Attempting to update a skill owned by a different office will result in an error.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `skillID` | int | Yes | Primary key of the skill to update. |
| `name` | string | No | Updated name of the skill. |
| `officeID` | int | No | Updated office assignment. Pass `-1` to make the skill global. |
| `visible` | int | No | Updated visibility: `1` = visible, `0` = hidden. |
| `serviceIDs` | array<int> | No | Updated array of service type IDs. Replaces any existing service type associations when provided. |
| `productIDs` | array<int> | No | Updated array of product (add-on) IDs. Replaces any existing product associations when provided. |

### Business Rules

- The `skillID` must reference a skill that belongs to one of the offices associated with your API credentials. Otherwise, the request is rejected with an ownership error.
- If `officeID` is omitted during update, it defaults to `-1` (all offices).
- If `visible` is omitted during update, it defaults to `0` (hidden).
- When `serviceIDs` or `productIDs` are included, the existing associations are replaced entirely with the new values.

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
  "requestAction": "update",
  "endpoint": "skill",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the skillID of the affected record
  "propertyName": "result"
}}
```
