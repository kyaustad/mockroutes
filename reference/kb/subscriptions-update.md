---
title: "Update"
slug: "subscriptions-update"
updated: 2026-10-16T22:30:14Z
published: 2026-10-16T22:30:14Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/subscriptions-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 7. Update

POST
    /api/subscription/update

Modifies an existing subscription. Accepts the same parameters as `create` (all optional), plus the required `subscriptionID`. `initialCharge` is accepted and changes the charge on the subscription’s initial ticket template. The other ticket-level fields (`serviceCharge`, `addons`, `initialAddons`) and the create-only scheduling fields (`addInitialService`, `initialServiceDate`) are not accepted here — use the `ticket/update` endpoint for ticket changes. Employee fields are matched to the subscription’s office the same way as on `create`.

**Status Transitions**
    Changing the `active` field triggers specific business logic:
    

- `1 → 0`: Freezes/holds the subscription.
- `0 → 1`: Reactivates the subscription.
- `-3 → 1`: Converts a lead to an active subscription (lead won).
- `1 → -3`: Reverts an active subscription back to a lead. This fails if appointments are already scheduled.
- `-3 → 0`: Not allowed. A lead cannot be directly frozen.
- `0 → -3`: Not allowed. A frozen subscription cannot revert to a lead.

**Contract Value Recalculation**
    Every successful update automatically recalculates the subscription’s `contractValue`. Any linked convenience payment plans also have their `nextChargeAmount` refreshed to reflect the new pricing. No additional call is required.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `subscriptionID` | int | Yes | Primary key of the subscription to update. Must belong to the API credential's office. |
| `onHold` | int | No | Set to `1` to place the subscription on hold, `0` to remove the hold. Update-only — not accepted on `create`. Allowed values: `0`, `1`. |
| `initialCharge` | number | No | New amount for the initial service ticket template. Only the charge changes; the template’s service type, tax setting, bill-to account, production value, discounts, and items are kept. |
| All other parameters from the Create endpoint are accepted as optional fields. Only send the fields you want to change. |

**Hold Restriction**
    Setting `onHold = 1` is rejected on a subscription whose effective `active` state (after applying the rest of this request) is not `1`. You cannot place an inactive subscription on hold.
  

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
  "endpoint": "subscription",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the subscriptionID of the affected record
  "propertyName": "result"
}}
```
