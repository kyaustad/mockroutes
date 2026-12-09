---
title: "Create"
slug: "tasks-create"
updated: 2026-10-16T22:30:14Z
published: 2026-10-16T22:30:14Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/tasks-create"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create

## 6. Create

POST
    /api/task/create

Creates a new task or alert. Returns the `taskID` of the newly created record. The task is automatically associated with the office linked to your API credentials.

**Category Validation**
    The `category` parameter must be a valid `taskCategoryID` for the office associated with your API key. Global categories (office ID `-1`) are also accepted. An invalid category will result in a validation error.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `type` | int | Yes | Type of entry to create. `0` = Task, `1` = Alert. |
| `customerID` | int | Yes | The customer this task pertains to. Must be a valid customer ID in the office. |
| `category` | int | Yes | Category ID of the task. Must be a valid `taskCategoryID` for the office. Standard values: Billing (1), Scheduling (2), Voice Mail (3), Service (4), Follow Up (5), Office (6), Feedback (7), Tech Flag (8), Reminder Reply (9), Customer Care (10), Sales (11), SMS Reply (12), Customer Status (13), Subscription Status (14), Appt Status (15). |
| `referenceID` | int | No | A contextual reference, typically a subscription ID the task relates to. Defaults to `0`. |
| `phone` | string | No | Phone number associated with the task. Defaults to `null`. |
| `addedBy` | int | No | Employee ID who created the task. Defaults to `0`. |
| `assignedTo` | int | No | Employee ID the task should be assigned to. Defaults to `0` (unassigned). |
| `dueDate` | date | No | Date the task is due (`YYYY-MM-DD` or `YYYY-MM-DD HH:MM:SS`). Must be a valid calendar date with a year ≥ 1753. Defaults to `0000-00-00`. |
| `task` | string | No | Free-text description of the task. Defaults to empty string. |
| `status` | int | No | Initial status. Allowed values: `-1` = Deleted, `0` = Pending, `1` = Completed, `2` = In Use, `3` = Urgent. Defaults to `0` (Pending). |
| `dateCompleted` | date | No | Completion timestamp. Must be a valid date if provided. Typically set when status changes to Completed. |
| `completedBy` | int | No | Employee ID of the user who completed the task. |
| `completionNotes` | string | No | Notes recorded at the time of completion. |

**Date Validation**
    The `dueDate` and `dateCompleted` fields are validated for correctness. Invalid calendar dates (e.g., February 30), dates before 1753, and unparseable strings will be rejected. The special value `0000-00-00` is accepted as a sentinel for "not set".
  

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
  "endpoint": "task",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the taskID of the affected record
  "propertyName": "result"
}}
```
