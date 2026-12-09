---
title: "Update Lead Stage"
slug: "service-plans-update-lead-stage"
updated: 2026-10-16T22:30:12Z
published: 2026-10-16T22:30:12Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/service-plans-update-lead-stage"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update Lead Stage

## 8. Update Lead Stage

POST
    /api/servicePlan/updateLeadStage

Updates the lead stage, status, or lost reason for a service plan that is currently a lead (`active = -3`). This endpoint enables lead pipeline management including converting leads to active subscriptions or marking them as lost.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `subscriptionID` | int | Yes | Primary key of the service plan subscription. Must be a positive integer and belong to the authenticated office. |
| `subscriptionLink` | string | No | Alternative to `subscriptionID`. The external subscription link used during import. If provided, the system resolves it to a `subscriptionID`. |
| `stageID` | int | No | Lead pipeline stage ID to assign. Use `0` for "Not Set". |
| `status` | int | No | Lead status transition. `0` = revert to open lead, `1` = convert to active subscription (lead won), `2` = lost, `3` = void. |
| `lostReason` | int | No | Lead lost reason ID. Typically provided when setting `status = 2` (lost). |

**Lead Conversion**
    Setting `status = 1` converts the lead into an active subscription. This triggers the lead conversion workflow, which may create appointments, generate contracts, and update the customer record. A lead that has already been won or voided cannot be converted again.
  **Subscription Link Resolution**
    If `subscriptionLink` is provided, it is resolved to a `subscriptionID` before processing. If the link cannot be resolved, the request fails with an error.
  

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
  "endpoint": "servicePlan",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the subscriptionID of the affected record
  "propertyName": "result"
}}
```
