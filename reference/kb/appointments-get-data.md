---
title: "Get Data"
slug: "appointments-get-data"
updated: 2026-10-16T22:29:56Z
published: 2026-10-16T22:29:56Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/appointments-get-data"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get Data

## 5. Get Data

POST
    /api/appointment/get

Retrieves full appointment records by their IDs. Results are limited to 1,000 records per request.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `appointmentIDs` | array<int> | Yes | One or more appointment IDs to retrieve. |
| `includeCancellationReason` | int | No | Send as `1` to include the `cancellationReason` and `appointmentCancellationReason` fields in the response. |
| `includeTargetPests` | int | No | Send as `1` to include the `targetPests` field as an array of insect IDs. |
| `includeCustomFields` | int | No | Send as `1` to include the `customFields` array of custom field names and values. |
| `includeCommissionSplit` | int | No | Send as `1` to include the `commissionSplit` array of technician commission data. |
| `includeGenericFlagAssignments` | int | No | Send as `1` to include an array of generic flag assignments associated with each appointment. |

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
  "endpoint": "appointment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the appointmentID of the affected record
  "propertyName": "result"
}}
```
