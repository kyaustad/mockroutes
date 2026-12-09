---
title: "Create"
slug: "routes-create"
updated: 2026-10-16T22:30:10Z
published: 2026-10-16T22:30:10Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/routes-create"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create

## 6. Create

POST
    /api/route/create

Creates a new route. The route is created within a group determined by the combination of `date` and `templateID`. If a matching group does not already exist, it can be auto-created (controlled by the `autoCreateGroup` flag). After creation, the settable properties (`assignedTech`, `title`) are applied via an internal update call.

**Day Auto-Creation**
    If a day record does not exist for the specified date, it will be automatically created with default groups. This allows route creation for any future date without prior day setup.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `date` | date | No | The date for the new route (`YYYY-MM-DD`). If the day record does not exist, it will be auto-created with default groups. |
| `templateID` | int | No | Route template ID from the office configuration. Used together with the date to determine which group the route is added to. The template must belong to the authenticated office. |
| `assignedTech` | int | No | Employee ID of the technician to assign. The technician must not already have a route on the same day. The employee must belong to the authenticated office. |
| `autoCreateGroup` | int | No | Controls behavior when no matching group exists for the date/template combination. `1` (default) = auto-create the group using the template title. `0` = reject the request if no group exists. |
| `groupID` | int | No | Manually specify the group to add the route to. The group must belong to the authenticated office. If both `groupID` and `templateID`/`date` are provided, they must resolve to the same group or an error is returned. |
| `title` | string | No | Subtitle / display name for the route card in the scheduling UI. |

**Technician Conflict Check**
    If `assignedTech` is provided, the system verifies that the technician does not already have a route assigned on the same day. If a conflict exists, the request is rejected with an error message.
  

### Business Rules

- **Template ownership:** The `templateID` must belong to the authenticated API key's office. Cross-office template usage is rejected.
- **Group ownership:** If `groupID` is provided, it must belong to the authenticated office.
- **Group/template consistency:** If both `groupID` and a date/template combination are provided and they resolve to different groups, the request fails.
- **Auto-create cascade:** When `autoCreateGroup=1`, the system creates the group and then creates a single route within it.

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
  "endpoint": "route",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the routeID of the affected record
  "propertyName": "result"
}}
```
