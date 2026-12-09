---
title: "Update Lead Stage"
slug: "subscriptions-update-lead-stage"
updated: 2026-10-16T22:30:14Z
published: 2026-10-16T22:30:14Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/subscriptions-update-lead-stage"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update Lead Stage

## 14. Update Lead Stage

POST
    /api/subscription/updateLeadStage

Updates lead pipeline information for a subscription that is in lead status (`active = -3`). Use this to advance leads through pipeline stages, convert them to active subscriptions, or mark them as lost.

**Subscription Link Resolution**
    You can identify the subscription either by `subscriptionID` or by `subscriptionLink` (an external reference from data import). If `subscriptionLink` is provided, the system resolves it to the corresponding `subscriptionID`.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `subscriptionID` | int | Cond. | The subscription to update. Required unless `subscriptionLink` is provided. |
| `subscriptionLink` | string | No | Alternative to `subscriptionID`. Resolves an external import reference to a subscription. |
| `stageID` | int | No | Lead pipeline stage ID. Set to `0` to clear the stage. The stage must exist in the system. |
| `status` | int | No | Lead status transition. `0` = convert to lead (revert from active), `1` = convert to active subscription (lead won), `2` = lost, `3` = void. |
| `lostReason` | int | No | Lost reason ID when marking a lead as lost. Must exist in the `lostReasons` table. |

**Business Rules**

- Setting `status = 1` (won) will convert the lead to an active subscription. Leads already in Won or Void status are skipped.
- Setting `status = 0` reverts an active subscription to lead status. This will fail if appointments are already scheduled.
- The `stageID` and `status` updates are processed independently — you can update both in a single request.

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
  "requestAction": "updateLeadStage",
  "endpoint": "subscription",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the subscriptionID of the affected record
  "propertyName": "result"
}}
```
