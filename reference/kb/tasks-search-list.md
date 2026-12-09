---
title: "Search / List"
slug: "tasks-search-list"
updated: 2026-10-16T22:30:14Z
published: 2026-10-16T22:30:14Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/tasks-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/task/search

Returns a list of task IDs (and optionally full records) matching the supplied filters. All filters are combined with AND logic. Results are ordered by `taskID ASC` and limited to 50,000 IDs per request.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `taskIDs` | int / array | No | Filter to one or more specific task IDs. |
| `officeID` | int | No | Filter to tasks belonging to a specific office. |
| `officeIDs` | int / array | No | Filter to tasks belonging to one or more offices. |
| `customerID` | int | No | Filter to tasks related to a specific customer. |
| `addedBy` | int | No | Filter to tasks created by a specific employee. |
| `assignedTo` | int | No | Filter to tasks assigned to a specific employee. |
| `completedBy` | int | No | Filter to tasks completed by a specific employee. |
| `type` | int | No | Filter by type: `0` = Task, `1` = Alert. |
| `dueDate` | date | No | Filter by due date. Supports range filtering with standard date operators. |
| `dateAdded` | date | No | Filter by creation date. Supports range filtering with standard date operators. |
| `category` | int | No | Filter to tasks in a specific category (e.g., `1` for Billing, `2` for Scheduling). |
| `referenceID` | int | No | Filter to tasks linked to a specific reference (typically a subscription ID). |
| `phone` | string | No | Filter to tasks associated with a specific phone number. |
| `dateUpdated` | date | No | Filter by last-updated date. Useful for incremental sync operations. |
| `status` | int | No | Filter by status: `0` = Pending, `1` = Completed, `2` = In Use, `3` = Urgent. |
| `includeData` | bool | No | If `1`, return full task records in addition to IDs. **Limited to 1,000 rows per request.** |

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
  "requestAction": "search",
  "endpoint": "task",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "taskIDs": [101, 102],
  "propertyName": "taskIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "taskIDsNoDataExported": [],
  "tasks": [
    {
      "taskID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "tasks"
}
```
