---
title: "Get Data"
slug: "service-types-get-data"
updated: 2026-10-16T22:30:12Z
published: 2026-10-16T22:30:12Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/service-types-get-data"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get Data

## 5. Get Data

POST
    /api/serviceType/get

Retrieves full service type records by their IDs. Returns all fields from the data model, including computed fields like `defaultCharge` and `defaultInitialCharge` that are derived from ticket templates. Results are ordered alphabetically by `description`.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `typeIDs` | int\|array | Yes | One or more service type IDs to retrieve. Accepts a single ID or a comma-separated list. |
| `serviceTypeIDs` | int\|array | No | Alias for `typeIDs`. If `typeIDs` is not provided or is empty, this parameter is used instead. Provided for backward compatibility. |
| `includeQuickBooksAccount` | int | No | Send as `1` to include a nested `quickBooks` array on each service type record containing the mapped QuickBooks Income account information. Only returns data if your database has QuickBooks Online account mappings configured. |

**Parameter Alias Behavior**
    The `serviceTypeIDs` parameter is only used as a fallback when `typeIDs` is not provided or is empty. If both are supplied, `typeIDs` takes precedence.
  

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
  "endpoint": "serviceType",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the typeID of the affected record
  "propertyName": "result"
}}
```

### Response with QuickBooks Data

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
  "endpoint": "serviceType",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the typeID of the affected record
  "propertyName": "result"
}}
```
