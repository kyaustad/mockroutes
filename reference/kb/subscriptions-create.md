---
title: "Create"
slug: "subscriptions-create"
updated: 2026-10-16T22:30:14Z
published: 2026-10-16T22:30:14Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/subscriptions-create"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create

## 6. Create

POST
    /api/subscription/create

Creates a new subscription for a customer. This also generates the initial ticket and recurring ticket templates. The `serviceID` must reference a service type with `templateType = SERVICE_TYPE`.

**Defaults**
    Many fields inherit default values from the service type configuration. If you omit optional fields like `frequency`, `billingFrequency`, or `agreementLength`, they will use the defaults defined on the service type.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `serviceID` | int | Yes | The service type ID for recurring services. Must have `templateType = SERVICE_TYPE` and belong to the same office. |
| `customerID` | int | Yes | The customer ID who will own this subscription. Must belong to the API credential's office. |
| `subscriptionLink` | string | No | External reference link for data import mapping. |
| `billToAccountID` | int | No | Billing account ID if different from the customer. Must belong to the same office. |
| `active` | int | No | Initial status. Default: `1`. Allowed: `0` (frozen), `1` (active). |
| `billingFrequency` | int | No | Invoice generation frequency. Default: `-1` (bill after each service). |
| `frequency` | int | No | Service scheduling frequency in days. `0` = one-time, `-1` = as needed. Defaults from service type. |
| `seasonalStart` | datetime | No | Start date for seasonal service window. |
| `seasonalEnd` | datetime | No | End date for seasonal service window. |
| `followupDelay` | int | No | Days after the initial service to schedule the first recurring service. Default: `-1` (use frequency). |
| `agreementLength` | int | No | Contract agreement length in months. |
| `preferredTech` | int | No | Employee ID of the preferred technician. `0` = no preference. |
| `preferredDays` | int | No | Preferred day of week. `0`=SUN, `1`=MON, `2`=TUE, `3`=WED, `4`=THU, `5`=FRI, `6`=SAT. |
| `preferredStart` | string | No | Preferred appointment start time in local time (format: `HH:MM:SS`, e.g., `08:00:00`). |
| `preferredEnd` | string | No | Preferred appointment end time in local time (format: `HH:MM:SS`, e.g., `17:00:00`). |
| `sourceID` | int | No | Source ID indicating how the subscription was acquired. |
| `subSourceID` | int | No | Sub-source ID for granular acquisition tracking. |
| `regionID` | int | No | Region ID for geographic assignment. |
| `renewalFrequency` | int | No | Renewal frequency in days. Default: `360`. |
| `renewalDate` | datetime | No | Explicit next renewal date. |
| `customDate` | datetime | No | Custom next appointment date, overriding the calculated schedule. |
| `customScheduleID` | int | No | ID of a pre-defined custom schedule template for services. Sets `frequency` to `-3` (custom). |
| `customSchedule` | object[] | No | Array of custom schedule objects. Each object requires `month` (1-12) and `day` (date of month). Overrides `customScheduleID`. Sets frequency to custom. Example: `[{"month":6,"day":26},{"month":7,"day":12}]` |
| `billingCustomScheduleTemplateID` | int | No | ID of a pre-defined custom schedule template for billing frequency. Sets `billingFrequency` to `-3`. |
| `billingCustomSchedule` | object[] | No | Array of custom-schedule objects for billing, defined inline. `billingCustomScheduleTemplateID` is ignored and `billingFrequency` is set to `-3`. Each entry: `month` (1-12), `day` (1-31), `amount` (decimal billing amount). Example: `[{"month":6,"day":26,"amount":150.00},{"month":7,"day":12,"amount":75.00}]` |
| `nextBillingDate` | date | No | Next billing date for the subscription. |
| `initialBillingDate` | date | No | Date for initial invoice generation. Only applies when `initialInvoice = INITIAL_BILLING_DATE`. |
| `duration` | int | No | Default appointment duration in minutes. `-1` = inherit from service type. |
| `dateAdded` | date | No | Sold date. Defaults to current date/time. |
| `soldDate` | date | No | Alias for `dateAdded`. |
| `soldBy` | int | No | Employee ID credited for the sale. Defaults to the user who added the subscription. |
| `soldBy2` | int | No | Additional employee who receives partial sales credit. |
| `soldBy3` | int | No | Additional employee who receives partial sales credit. |
| `addedBy` | int | No | Employee ID of the user who created the subscription. |
| `dateCancelled` | date | No | Cancellation date for import purposes. |
| `leadValue` | number | No | Monetary value of the lead (applicable when creating as a lead). |
| `expirationDate` | date | No | Expiration date for the subscription. |
| `billingTermsDays` | int | No | Net billing terms in days. |
| `poNumber` | string | No | Purchase order number. |
| `callAhead` | int | No | Minutes before appointment to call the customer. |
| `autopayPaymentProfileID` | int | No | Payment profile ID for autopay. |
| `autoSchedule` | int | No | Auto-scheduling behavior. `-1` = Due Date Method, `0` = No auto-schedule, `1` = next appointment, `&gt;1` = next X appointments. Initial appointment must already be scheduled. |
| `convertToLead` | int | No | Set to `1` to automatically convert the new subscription to lead status (`active = -3`) following the create request. |
| `serviceCharge` | int | No | Amount charged per recurring service. To modify after creation, use `ticket/update` with `templateType=R`. |
| `addons` | object[] | No | Array of recurring ticket add-on objects. See `ticket/createAddon` for the structure. To modify after creation, use `ticket/update` with `templateType=R`. |
| `initialCharge` | int | No | Amount charged for the initial service. Defaults to `initialQuote - discount` from the service type. |
| `initialAddons` | object[] | No | Array of initial ticket add-on objects. See `ticket/createAddon` for the structure. |
| `initialInvoice` | string | No | When to generate the initial invoice. Allowed values: `INITIAL_COMPLETION`, `SIGNED_AGREEMENT`, `INITIAL_BILLING_DATE`, `CUSTOM_SCHEDULE`. |
| `capacityEstimateValue` | int | No | Capacity estimate value for resource planning. |
| `addInitialService` | int | No | When `1`, auto-schedules the initial appointment on `initialServiceDate` using the subscription's scheduling preferences. Defaults to `0`. Allowed values: `0`, `1`. |
| `initialServiceDate` | date | Conditional | Date to schedule the initial appointment on. Required when `addInitialService=1`. |

**Employee Fields Are Matched to the Subscription’s Office**
    `soldBy`, `soldBy2`, `soldBy3`, `preferredTech`, and `addedBy` are matched to the employee’s record in the subscription’s office. If you send the ID of a roaming employee’s account from another office, it’s replaced with that employee’s account in the subscription’s office. If the employee has no record in that office, the request fails with *Invalid employee for field <field>*. A value of `0` is left as-is.
  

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
  "requestAction": "create",
  "endpoint": "subscription",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the subscriptionID of the affected record
  "propertyName": "result"
}}
```

**Response with addInitialService = 1**
    When `addInitialService` is set to `1`, `result` is an object instead of a bare ID: `{ "subscriptionID": 101, "initialAppointmentID": 5001 }`.
