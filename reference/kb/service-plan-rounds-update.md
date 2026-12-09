---
title: "Update"
slug: "service-plan-rounds-update"
updated: 2026-10-16T22:30:10Z
published: 2026-10-16T22:30:10Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/service-plan-rounds-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 6. Update

POST
    /api/servicePlanRound/update

Modifies an existing service plan round. You can update the round's description, date window, delay settings, and skip status. Only fields you wish to change need to be included.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `subscriptionID` | int | Yes | Primary key of the subscription (round) to update. |
| `description` | string | No | Updated description/abbreviation for the round. |
| `startDate` | datetime | No | Updated start date for this service round. |
| `endDate` | datetime | No | Updated end date for this service round. |
| `daysAfterPrerequisite` | int | No | Days to wait after the prior round completes. Default: `0`. |
| `maxDelay` | int | No | Maximum number of days to wait before starting this round. Default: `0`. |
| `skipped` | enum | No | Skip status. Allowed values: `NOT_SKIPPED`, `MANUAL_SKIPPED`, `OMITTED`. |
| `skipReasonID` | int | No | Skip reason ID (from `skipReasons` table). Used when `skipped = MANUAL_SKIPPED`. |
| `skippedNotes` | string | No | Free-text notes explaining the skip reason. |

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
  "endpoint": "servicePlanRound",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the subscriptionID of the affected record
  "propertyName": "result"
}}
```
