---
title: "Get"
slug: "time-clock-categorys-get"
updated: 2026-10-16T22:30:16Z
published: 2026-10-16T22:30:16Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/time-clock-categorys-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/timeClockCategory/get

Retrieves one or more full clock category records by their IDs. Results are scoped to the offices associated with your API credentials; global categories (`officeID = -1`) are always included.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `clockCategoryID` | int | Yes | The primary key of the clock category to retrieve. |

### Response

Returns a single record object containing all fields from the [Data Model](/apidocs/time-clock-categorys-get#data-model).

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
  "endpoint": "timeClockCategory",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "timeClockCategorys": [
    {
      "clockCategoryID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "timeClockCategorys"
}}
```
