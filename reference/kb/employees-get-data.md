---
title: "Get Data"
slug: "employees-get-data"
updated: 2026-10-16T22:30:04Z
published: 2026-10-16T22:30:04Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/employees-get-data"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get Data

## 5. Get Data

POST
    /api/employee/get

Retrieves full employee records by ID. Each record includes the complete data model fields, the employee's access-control profile description, and optionally nested commission data.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `employeeIDs` | int\|array | Yes | One or more employee IDs to retrieve. |
| `includeCommissionData` | int | No | Send as `1` to include a nested `commissionRates` array for each employee. Includes both direct and profile-based commission rate configurations. |
| `dataLink` | int | No | Send as `1` to merge linked data from related endpoints. |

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
  "requestAction": "get",
  "endpoint": "employee",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "employees": [
    {
      "employeeID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "employees"
}}
```
