---
title: "Create"
slug: "groups-create"
updated: 2026-10-16T22:30:06Z
published: 2026-10-16T22:30:06Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/groups-create"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create

## 6. Create

POST
    /api/group/create

Creates a new scheduling group. The group is associated with a specific date and template. If no day record exists for the given date, one is automatically created. Default settings such as notification preferences, buffer times, and the group title are inherited from the specified template.

**Template Inheritance**
    When a group is created, the system copies `defaultNotifications` and `buffer` from the template. If no `title` is provided, the template's `templateName` is used as the group title.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `date` | date | No | The calendar date to assign this group to (`YYYY-MM-DD`). A day record is auto-created if one does not already exist for the given date. |
| `templateID` | int | No | The ID of the template to create the group from. The template must belong to one of the offices associated with your API credentials. Determines default notification, buffer, and title settings. |
| `title` | string | No | A custom title for the group. **Maximum 30 characters.** If omitted or empty, the template's `templateName` is used instead. |

### Business Rules

- **Template ownership validation:** If a `templateID` is provided and is greater than zero, the system verifies that the template belongs to an office accessible by your API credentials. If the template does not belong to an authorized office, the request is rejected with an error.
- **Day auto-creation:** The system automatically resolves or creates a day record for the given `date`. There is no need to call a separate Day API beforehand.
- **Title fallback:** When `title` is empty or not provided, the group title defaults to the template's name.

### Response

Returns the `groupID` of the newly created group.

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
  "endpoint": "group",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the groupID of the affected record
  "propertyName": "result"
}}
```

**Template Ownership**
    Attempting to use a `templateID` that does not belong to your office will result in an error: *"Template {id} does not belong to office {officeID}."*
