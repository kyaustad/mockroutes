---
title: "Update"
slug: "groups-update"
updated: 2026-10-16T22:30:06Z
published: 2026-10-16T22:30:06Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/groups-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 7. Update

POST
    /api/group/update

Modifies an existing group record. Currently, only the `title` field can be updated. The `templateID` and `date` are immutable after group creation. Pass only the fields you wish to change along with the required `groupID` identifier.

**Immutable Fields**
    The `templateID` and `date` cannot be changed after a group is created. To change the template or date, delete the group and create a new one.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `groupID` | int | Yes | Primary key of the group to update. The group must belong to an office accessible by your API credentials. |
| `title` | string | No | New title for the group. **Maximum 30 characters.** |

### Business Rules

- **Ownership validation:** The system verifies that the specified `groupID` belongs to an office accessible by your API credentials. If the group does not belong to an authorized office, the request is rejected with an error.
- **No-op safety:** If no mutable fields are included in the request (i.e. `title` is not provided), the record is not saved but the `groupID` is still returned successfully.
- **Mutable fields:** Only `title` is currently supported for update. All other create-time parameters (`templateID`, `date`) are immutable.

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
  "endpoint": "group",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the groupID of the affected record
  "propertyName": "result"
}}
```
