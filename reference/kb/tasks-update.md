---
title: "Update"
slug: "tasks-update"
updated: 2026-10-16T22:30:14Z
published: 2026-10-16T22:30:14Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/tasks-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 7. Update

POST
    /api/task/update

Modifies an existing task. Pass only the fields you wish to change along with the required `taskID`. The task must belong to an office associated with your API credentials; otherwise the request is rejected with an ownership error.

**Office Ownership Check**
    The API verifies that the specified `taskID` belongs to one of the offices associated with the API key in use. Attempting to update a task from a different office will result in the error: "Task does not belong to the office key in use."
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `taskID` | int | Yes | Primary key of the task to update. |
| `type` | int | No | Update the type. `0` = Task, `1` = Alert. |
| `customerID` | int | No | Change the customer this task is associated with. |
| `category` | int | No | Change the task category. Must be a valid `taskCategoryID` for the office. |
| `referenceID` | int | No | Update the reference link (e.g., subscription ID). |
| `phone` | string | No | Update the phone number. |
| `addedBy` | int | No | Update the creating employee ID. |
| `assignedTo` | int | No | Reassign the task to a different employee. |
| `dueDate` | date | No | Update the due date. Same validation rules as create. |
| `task` | string | No | Update the task description text. |
| `status` | int | No | Update the status. Allowed values: `-1` = Deleted, `0` = Pending, `1` = Completed, `2` = In Use, `3` = Urgent. |
| `dateCompleted` | date | No | Set or update the completion timestamp. |
| `completedBy` | int | No | Set or update the completing employee. |
| `completionNotes` | string | No | Add or update completion notes. |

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
  "endpoint": "task",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the taskID of the affected record
  "propertyName": "result"
}}
```
