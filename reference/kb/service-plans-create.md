---
title: "Create"
slug: "service-plans-create"
updated: 2026-10-16T22:30:12Z
published: 2026-10-16T22:30:12Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/service-plans-create"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create

## 6. Create

POST
    /api/servicePlan/create

Creates a new service plan subscription. The `serviceID` must reference a service type with `templateType = 'SERVICE_PLAN_TYPE'`; otherwise the request will be rejected. The system automatically sets `officeID` and `addedBy` from the authenticated session.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `serviceID` | int | Yes | The service type ID for the plan. **Must** have `templateType = 'SERVICE_PLAN_TYPE'`. The service type must belong to the authenticated office. |
| `customerID` | int | Yes | Customer ID who will own this service plan. Must belong to the authenticated office. |
| `billToAccountID` | int | No | Billing account ID. Must belong to the authenticated office. Defaults to the customer's primary account. |
| `active` | int | No | Initial status. `0` = frozen, `1` = active, `-3` = lead. **Default: 1**. Allowed values: `0`, `1`, `-3`. |
| `billingFrequency` | int | No | Invoice frequency. `-1` / `0` = after each service. Positive values = days between invoices. **Default: -1**. |
| `frequency` | int | No | Service scheduling frequency in days. `0` = one-time, `-1` = as needed. Divisible by 30 = months. |
| `seasonalStart` | datetime | No | Seasonal start date for the service plan. |
| `seasonalEnd` | datetime | No | Seasonal end date for the service plan. |
| `followupDelay` | int | No | Days after initial service to schedule first recurring. `-1` = use frequency. **Default: -1**. |
| `agreementLength` | int | No | Agreement length in months. |
| `preferredTech` | int | No | Preferred technician employee ID. `0` = no preference. |
| `preferredDays` | int | No | Preferred day of week. `0`=SUN, `1`=MON, `2`=TUE, `3`=WED, `4`=THU, `5`=FRI, `6`=SAT. |
| `preferredStart` | string | No | Preferred start time window in local time (e.g., `08:00:00`). |
| `preferredEnd` | string | No | Preferred end time window in local time (e.g., `14:30:00`). |
| `sourceID` | int | No | Subscription source ID. |
| `subSourceID` | int | No | Subscription sub-source ID. |
| `regionID` | int | No | Region ID for the service plan. |
| `renewalFrequency` | int | No | How often the subscription is due for renewal. |
| `renewalDate` | datetime | No | Next renewal date. |
| `customDate` | datetime | No | Custom next appointment date. |
| `customScheduleID` | int | No | ID of a pre-defined custom schedule. Sets frequency to `-3`. Alias for `serviceScheduleTemplateID`. |
| `customSchedule` | object | No | Array of custom-schedule objects: `[{"month": 6, "day": 26}, {"month": 7, "day": 12}]`. Overrides `customScheduleID`. |
| `billingCustomScheduleTemplateID` | int | No | Pre-defined custom schedule template for billing. Sets billing frequency to `-3`. |
| `nextBillingDate` | date | No | Next billing date for the plan. |
| `initialBillingDate` | date | No | Initial billing date. Applies when `initialInvoice = INITIAL_BILLING_DATE`. |
| `duration` | int | No | Default appointment duration in minutes. `-1` = inherit from service type. |
| `leadValue` | number | No | Value of the lead (when creating as a lead with `active = -3`). |
| `expirationDate` | date | No | Expiration date of the plan. |
| `addedBy` | int | No | Employee ID who added the plan. Auto-set from session if not provided. |
| `dateCancelled` | date | No | Cancellation date (if creating a pre-cancelled plan). |
| `dateAdded` | date | No | Sold date. Defaults to current date/time. |
| `soldDate` | date | No | Alias for `dateAdded`. |
| `billingTermsDays` | int | No | Net billing days for payment terms. |
| `poNumber` | string | No | Purchase order number. |
| `callAhead` | int | No | Call-ahead time in minutes before appointment. |
| `autopayPaymentProfileID` | int | No | Payment profile ID for autopay. |
| `soldBy` | int | No | Employee ID credited for the sale. Alias for `creditTo`. |
| `soldBy2` | int | No | Additional employee credited for the sale. |
| `soldBy3` | int | No | Additional employee credited for the sale. |
| `autoSchedule` | int | No | Auto-schedule mode. `-1` = due date method, `0` = no auto-schedule, `1` = next appointment, `&gt;1` = next X appointments. |
| `convertToLead` | int | No | If `1`, automatically convert the plan to a lead after creation. |
| `subscriptionLink` | string | No | External subscription link for import/integration. |
| `serviceCharge` | int | No | Recurring service charge amount. To edit after creation, use `ticket/update`. |
| `initialCharge` | int | No | Initial service charge. To edit after creation, use `ticket/update`. |
| `addons` | object | No | Array of recurring ticket add-on objects. See `ticket/createAddon` for format. |
| `initialAddons` | object | No | Array of initial ticket add-on objects. See `ticket/createAddon` for format. |
| `initialInvoice` | string | No | When the initial invoice is generated. Allowed: `INITIAL_COMPLETION`, `SIGNED_AGREEMENT`, `INITIAL_BILLING_DATE`, `CUSTOM_SCHEDULE`. |
| `capacityEstimateValue` | int | No | Capacity estimate value for scheduling. |
| `nextServicePlanRoundID` | int | No | **Service Plan parameter.** The `servicePlanRoundID` of the next upcoming service round. |
| `endBillingDate` | date | No | **Service Plan parameter.** Date of the last invoice for this service plan. |

**Validation Rules**

- `customerID` must belong to the authenticated office.
- `billToAccountID` (if provided) must belong to the authenticated office.
- `serviceID` must belong to the authenticated office and have `templateType = 'SERVICE_PLAN_TYPE'`.
- `initialInvoice` must be one of the four allowed values if provided.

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
  "endpoint": "servicePlan",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the subscriptionID of the affected record
  "propertyName": "result"
}}
```
