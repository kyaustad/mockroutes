---
title: "Reset Password"
slug: "employees-reset-password"
updated: 2026-10-16T22:30:04Z
published: 2026-10-16T22:30:04Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/employees-reset-password"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Reset Password

## 9. Reset Password

POST
    /api/employee/reset

Sends a password-reset notification to an employee via email and/or SMS. The system generates a temporary recovery code and delivers it through the specified channel(s). To directly set a password to a specific value, use the `employee/update` endpoint with the `password` parameter instead.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `employeeID` | int | Conditional | The employee ID to reset. Either `employeeID` or `username` must be provided. |
| `username` | string | Conditional | The login username of the employee. Used to look up the employee when `employeeID` is not provided. |
| `sendEmail` | int | No | Send as `1` to deliver the recovery code via email. This is the default if neither `sendEmail` nor `sendSMS` is specified. |
| `sendSMS` | int | No | Send as `1` to deliver the recovery code via SMS to the employee's phone number. |

**Default Delivery Channel**
    If neither `sendEmail` nor `sendSMS` is specified, the system defaults to sending via email. You can send both by setting both parameters to `1`.
  **Office Scope**
    The target employee must belong to an office associated with the current API key. Attempting to reset a password for an employee outside your office scope will return an error.
  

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
  "requestAction": "reset",
  "endpoint": "employee",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the employeeID of the affected record
  "propertyName": "result"
}}
```
