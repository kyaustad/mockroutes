---
title: "Update"
slug: "service-plans-update"
updated: 2026-10-16T22:30:12Z
published: 2026-10-16T22:30:12Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/service-plans-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 7. Update

POST
    /api/servicePlan/update

Updates an existing service plan subscription. All parameters from the create endpoint are accepted as optional fields (except `serviceCharge`, `initialCharge`, `addons`, and `initialAddons`, which must be modified through the `ticket/update` endpoint). Only the provided fields are modified; omitted fields remain unchanged.

If the `active` status changes (e.g., from active to frozen or vice versa), the system automatically handles subscription status transition logic including cancellation workflows and lead reversion.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `subscriptionID` | int | Yes | Primary key of the service plan to update. |
| `serviceID` | int | No | Update the service type. Must be a valid `SERVICE_PLAN_TYPE`. |
| `customerID` | int | No | Transfer to a different customer (must belong to the same office). |
| `billToAccountID` | int | No | Update the billing account. |
| `active` | int | No | Change status. `0` = frozen, `1` = active, `-3` = lead. Triggers status transition logic. |
| `billingFrequency` | int | No | Update invoice frequency. |
| `frequency` | int | No | Update service scheduling frequency. |
| `agreementLength` | int | No | Update agreement length in months. |
| `preferredTech` | int | No | Update preferred technician. |
| `preferredDays` | int | No | Update preferred day of week (0-6). |
| `preferredStart` | string | No | Update preferred start time. Must match `HH:MM:SS` format. |
| `preferredEnd` | string | No | Update preferred end time. Must match `HH:MM:SS` format. |
| `sourceID` | int | No | Update subscription source. |
| `subSourceID` | int | No | Update subscription sub-source. |
| `regionID` | int | No | Update region. |
| `renewalFrequency` | int | No | Update renewal frequency. |
| `renewalDate` | datetime | No | Update next renewal date. |
| `nextBillingDate` | date | No | Update next billing date. |
| `initialBillingDate` | date | No | Update initial billing date. |
| `dateCancelled` | date | No | Set or update cancellation date. |
| `dateAdded` | date | No | Update the sold/created date. |
| `soldBy` | int | No | Update primary sales credit. |
| `autoSchedule` | int | No | Update auto-schedule mode. Changing this resets auto-scheduled appointments. |
| `initialInvoice` | string | No | Update initial invoice generation rule. Must be a valid option. |
| `leadValue` | number | No | Update lead value (only valid when plan is a lead). |

All other optional parameters from the [Create](/apidocs/service-plans-update#create) section are also accepted (excluding `serviceCharge`, `initialCharge`, `addons`, and `initialAddons`).

**Status Change Side Effects**
    Changing the `active` field triggers subscription status transition logic. For example, freezing an active plan may cancel pending appointments, and reactivating a frozen plan may trigger rescheduling.
  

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
  "endpoint": "servicePlan",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the subscriptionID of the affected record
  "propertyName": "result"
}}
```
