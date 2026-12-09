---
title: "Dealias"
slug: "employees-dealias"
updated: 2026-10-16T22:30:04Z
published: 2026-10-16T22:30:04Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/employees-dealias"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Dealias

## 8. Dealias

POST
    /api/employee/dealias

Finds all employee IDs associated with a given employee via roaming-rep or employee-link relationships. This is essential for multi-office reporting, where a single person may have separate employee records in each office linked through a common master account or external employee link.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `employeeID` | int | Conditional | Primary key of the employee to resolve. Either `employeeID` or `employeeLink` must be provided. When both are provided, `employeeID` takes precedence. |
| `employeeLink` | int | Conditional | External employee link identifier to resolve. Used when `employeeID` is not provided. |
| `active` | int | No | Filter results by active status. `0`: Inactive, `1`: Active. |
| `useBothKeys` | int | No | Send as `1` to search using both roaming-rep and employee-link relationships simultaneously (UNION). This returns the broadest set of linked employees. |

**Resolution Logic**

- When `useBothKeys=1` and `employeeID` is provided: resolves via both roaming-rep chain and employee-link, ignoring `employeeLink` parameter.
- When `employeeID` is provided (without `useBothKeys`): resolves via roaming-rep relationship only.
- When only `employeeLink` is provided: resolves via employee-link relationship only.

### Response

Returns a map of `employeeID` to `officeID` for all linked employee records.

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
  "requestAction": "dealias",
  "endpoint": "employee",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the employeeID of the affected record
  "propertyName": "result"
}}
```
