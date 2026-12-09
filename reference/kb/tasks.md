---
title: "Tasks"
slug: "tasks"
updated: 2026-10-16T22:29:45Z
published: 2026-10-16T22:29:45Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/tasks"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Tasks

FR
    FieldRoutes

# Tasks API Reference

Create, retrieve, update, and search tasks and alerts assigned to customers and employees.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Tasks API manages **tasks** and **alerts** within the FieldRoutes platform. Tasks are actionable work items that can be assigned to employees and linked to specific customers and subscriptions. Alerts are similar in structure but serve as notifications or flags that require attention. Both share the same data model and endpoints, distinguished by the `type` field.

Each task belongs to a single office and is categorized using task categories (e.g., Billing, Customer Care, Scheduling). Tasks carry a status lifecycle from Pending through Completed, with support for urgency flagging and soft deletion.

Common use-cases include:

- Querying all pending or urgent tasks assigned to a specific employee to build a daily work queue.
- Creating follow-up tasks automatically after a service appointment is completed.
- Searching for overdue tasks by filtering on `dueDate` and `status` to generate escalation reports.
- Updating a task to mark it as completed and recording completion notes and the completing employee.
- Building integrations that sync FieldRoutes tasks with external CRM or project management systems.

**Tip**
    Use `includeData=1` on the search endpoint to retrieve full task records in a single request instead of making separate get calls for each task ID. This is limited to 1,000 records per request.
  **Deleted Customers and Negative `officeID`**
    When a customer is deleted, FieldRoutes soft-deletes the customer and its related records by negating their `officeID` (for example, office `5` becomes `-5`). A negative `officeID` therefore indicates the record belongs to a deleted customer; such records are excluded from normal office-scoped queries.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/task/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/task/search HTTP/1.1
Host: mycompany.fieldroutes.com
Content-Type: application/json

{
  "authenticationToken": "YOUR_AUTH_TOKEN",
  "authenticationKey": "YOUR_AUTH_KEY",
  ...
}
```

**Security Note**
    Never expose your API credentials in client-side code or public repositories. Rotate keys immediately if they are compromised.
  

## 3. Data Model

The following fields are returned in full Task records when using `getData` or `search` with `includeData=1`. The underlying table is `taskList`, aliased as `tt`, with a left join to `taskCategories` for the category description.

| Field | Type | Description |
| --- | --- | --- |
| `taskIDs` | int | Primary key. Unique identifier for the task record. |
| `officeID` | int | The FieldRoutes office that owns this task. A negative value (e.g. `-5`) indicates the record belongs to a deleted customer. |
| `customerID` | int | The customer this task is related to. |
| `addedBy` | int | Employee ID of the user who created the task. |
| `assignedTo` | int | Employee ID of the user the task is assigned to. |
| `completedBy` | int | Employee ID of the user who completed the task. `0` or empty if not yet completed. |
| `type` | int | Distinguishes between task types. `0` = Task, `1` = Alert. |
| `dueDate` | datetime | Date and time the task or alert is due. Format: `YYYY-MM-DD HH:MM:SS`. |
| `dateAdded` | datetime | Timestamp when the task was created. |
| `dateCompleted` | datetime | Timestamp when the task was completed. Empty or `0000-00-00` if not yet completed. |
| `category` | int | Task category ID. References the `taskCategories` table. |
| `categoryDescription` | string | Human-readable name of the task category (e.g., "Billing", "Customer Care"). Sourced from the joined `taskCategories` table. |
| `task` | string | Free-text description of the task or alert. |
| `completionNotes` | string | Notes added when the task was completed. |
| `referenceID` | int | A contextual reference ID, typically a subscription ID that the task relates to. `0` if not linked. |
| `phone` | string | Phone number associated with the task, if applicable. |
| `dateUpdated` | datetime | Timestamp of the most recent update to the task record. |
| `status` | int | Current status of the task. Values: `0` = Pending, `1` = Completed, `2` = In Use, `3` = Urgent. |

**Task Categories**
    The following are the standard task category IDs: Appt Status (15), Billing (1), Customer Care (10), Customer Status (13), Feedback (7), Follow Up (5), Office (6), Reminder Reply (9), Sales (11), Scheduling (2), Service (4), SMS Reply (12), Subscription Status (14), Tech Flag (8), Voice Mail (3). Categories must be valid for the office associated with your API credentials.
  

## 8. Error Handling

All error responses share a consistent envelope:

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

Business-logic rejections (e.g., validation failures) may return HTTP `200` with `success: false` and a descriptive message. Always check the `success` flag, not only the HTTP status.

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value (e.g., non-numeric ID, invalid date format, disallowed status value). |
| `404` | Task not found for the supplied `taskID`. |
| `200` + `success:false` | Business rule violation. See error/message field for details. |
| `500` | Internal server error — contact FieldRoutes support. |

### Common Validation Errors

| Condition | Message |
| --- | --- |
| Invalid category ID | "Invalid category: {id}. Must be a valid taskCategoryID for the office." |
| Category not a positive integer | "category must be a positive integer." |
| Task does not belong to the API key's office | "Task does not belong to the office key in use." |
| Invalid date value for `dueDate` or `dateCompleted` | "Invalid {field}: '{value}' is not a valid date." |
| Missing required parameter | "Missing required parameter: {parameterName}." |
| Invalid `type` value | "type must be one of: 0, 1." |
| Invalid `status` value | "status must be one of: -1, 0, 1, 2, 3." |

## 9. Full Examples

### Example 1: Search for Pending Tasks Assigned to an Employee

```
## Request
POST /api/task/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "assignedTo": "8",
  "status": "0",
  "includeData": "1"
}

## Response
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
}}
```

### Example 2: Create a Billing Follow-Up Task

```
## Request
POST /api/task/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "type": "0",
  "customerID": "500",
  "category": "1",
  "assignedTo": "8",
  "dueDate": "2026-04-15",
  "task": "Call customer about past-due balance",
  "referenceID": "789",
  "phone": "555-0100",
  "status": "0"
}

## Response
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

### Example 3: Mark a Task as Completed

```
## Request
POST /api/task/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "taskID": "204",
  "status": "1",
  "completedBy": "8",
  "dateCompleted": "2026-04-06 16:45:00",
  "completionNotes": "Customer paid balance in full via phone"
}

## Response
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

### Example 4: Create an Urgent Alert

```
## Request
POST /api/task/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "type": "1",
  "customerID": "612",
  "category": "4",
  "assignedTo": "15",
  "task": "Customer reported recurring pest issue after last service",
  "status": "3",
  "referenceID": "1024"
}

## Response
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

### Example 5: Search Tasks by Customer and Date Range

```
## Request
POST /api/task/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerID": "500",
  "dateAdded": "2026-03-01",
  "includeData": "0"
}

## Response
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
}}
```
