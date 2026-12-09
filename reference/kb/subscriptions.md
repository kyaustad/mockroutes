---
title: "Subscriptions"
slug: "subscriptions"
updated: 2026-10-16T22:29:44Z
published: 2026-10-16T22:29:44Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/subscriptions"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Subscriptions

FR
    FieldRoutes

# Subscriptions API Reference

Create, retrieve, update, and manage customer service subscriptions, initial add-ons, and lead stages.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Subscriptions API manages **Service Subscriptions** — recurring service agreements between your company and a customer. A subscription defines which service type is performed, how often it recurs, pricing, preferred technician, scheduling preferences, and billing configuration.

Common use-cases include:

- Creating a new subscription when a customer signs up for a recurring pest control or lawn care plan.
- Searching for subscriptions due for renewal or filtering by cancellation date for churn reporting.
- Converting a lead to an active subscription (or reverting an active subscription back to a lead).
- Managing initial service add-ons such as one-time treatments or products bundled with the first visit.
- Updating lead stage and status to track the sales pipeline for subscriptions in lead status.

**Lead Status**
    `active = -3` identifies a subscription that is in **lead** status — a prospective sale that has not yet been converted into an active subscription. This is a current, supported status: new subscriptions can be created as leads (`convertToLead`), filtered by it in search, and advanced through the sales pipeline with the `updateLeadStage` endpoint. (Leads are tracked at the subscription level; the legacy customer-level lead status is documented in the Customers API.)
  **Service Type Validation**
    When creating a subscription, the `serviceID` must reference a service type with `templateType = SERVICE_TYPE`. Service plan or service round types will be rejected. Ensure the service type belongs to the same office as the API credentials.
  **Deleted Customers and Negative `officeID`**
    When a customer is deleted, FieldRoutes soft-deletes the customer and its related records by negating their `officeID` (for example, office `5` becomes `-5`). A negative `officeID` therefore indicates the record belongs to a deleted customer; such records are excluded from normal office-scoped queries.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/subscription/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/subscription/search HTTP/1.1
Host: mycompany.fieldroutes.com
Content-Type: application/json

{
  "authenticationToken": "YOUR_AUTH_TOKEN",
  "authenticationKey": "YOUR_AUTH_KEY",
  ...
}
```

**Security Note**
    Never expose your API credentials in client-side code or public repositories. Rotate keys immediately if they are compromised.
  

## 3. Data Model

The following fields are returned in full Subscription records (via `getData` or `search` with `includeData=1`).

| Field | Type | Description |
| --- | --- | --- |
| `subscriptionID` | int | Unique primary key identifying this subscription. |
| `customerID` | int | The customer who owns this subscription. |
| `billToAccountID` | int | The billing account to which invoices for this subscription are sent. May differ from `customerID` in multi-account setups. |
| `officeID` | int | The FieldRoutes office that manages this subscription. A negative value (e.g. `-5`) indicates the record belongs to a deleted customer. |
| `dateAdded` | datetime | Date and time the subscription was created (sold date). |
| `contractAdded` | datetime | Date the most recent contract was added for this subscription. |
| `active` | int | Subscription status. `1` = Active (placed in job pool), `0` = Frozen (inactive), `-3` = Lead (prospective sale not yet converted to an active subscription). |
| `activeText` | string | Human-readable version of the `active` field: "Active" or "Frozen". |
| `initialQuote` | double | The retail quoted price for the initial service on this subscription before any discounts. |
| `initialDiscount` | double | The discount amount applied to the initial service. |
| `initialServiceTotal` | double | Net initial service amount (`initialQuote - initialDiscount`). Does not include add-on charges. |
| `yifDiscount` | double | Discount provided when the customer pays for a full year in advance (Year-In-Full discount). |
| `recurringCharge` | double | The subtotal charged for each recurring service visit. |
| `contractValue` | decimal | Calculated total contract value: initial total plus the number of recurring services multiplied by `recurringCharge`. Exact calculation varies by billing preferences. |
| `annualRecurringValue` | decimal | Annualized recurring revenue. Calculated as `recurringCharge` multiplied by the number of services per year, adjusted for billing frequency. |
| `billingFrequency` | int | How often invoices are generated. `0` or `-1` = billed after each service. Positive values = frequency in days. `CUSTOM` = custom billing schedule. |
| `frequency` | int | Service scheduling frequency. `0` = one-time, `-1` = as needed. Positive values = days between services (divisible by 30 means months, e.g., 90 = every 3 months). `CUSTOM` = custom schedule. |
| `followupService` | int | Number of days after the initial service to schedule the first recurring service. |
| `agreementLength` | decimal | Length of the service agreement in months. |
| `nextService` | datetime | When the next service is due. If null or in the past, check `nextAppointmentDueDate` instead. |
| `lastCompleted` | datetime | Timestamp of the most recently completed service. |
| `serviceID` | int | The service type ID used for recurring services on this subscription. |
| `serviceType` | string | Human-readable description of the service type (e.g., "Quarterly Pest Control"). |
| `soldBy` | int | Employee ID credited for selling this subscription. Used in commissions and sales reporting. |
| `soldBy2` | int | Additional employee ID that receives partial credit for this sale. |
| `soldBy3` | int | Additional employee ID that receives partial credit for this sale. |
| `preferredTech` | int | Employee ID of the customer's preferred technician. `0` = no preference. |
| `addedBy` | int | Employee ID of the user who originally created the subscription. |
| `initialAppointmentID` | int | Appointment ID for the initial service visit. |
| `initialStatus` | int | Status code of the initial appointment. `0` = Pending, `1` = Completed, `2` = No Show, `-1` = Cancelled. |
| `initialStatusText` | string | Human-readable initial appointment status: "Pending", "Completed", "No Show", "Cancelled", or "No Appointment". |
| `dateCancelled` | datetime | Date the subscription was cancelled. Returns `0000-00-00 00:00:00` if not cancelled. |
| `dateUpdated` | datetime | Timestamp of the last modification to this subscription. |
| `nextAppointmentDueDate` | datetime | Due date of the next pending appointment for this subscription. Useful when `nextService` is null or outdated. |
| `cxlNotes` | string | Concatenated notes associated with cancellation events on this subscription. |
| `cancelledBy` | int | Employee ID who performed the cancellation. `0` indicates the system performed the cancellation automatically. |
| `subscriptionLink` | string | External reference link used during data imports to map subscriptions from external systems. |
| `poNumber` | string | Purchase order number associated with this subscription. |
| `appointmentIDs` | string | Comma-separated list of every appointment ID attached to this subscription. |
| `completedAppointmentIDs` | string | Comma-separated list of completed appointment IDs for this subscription. |
| `initialAppointment` | object | Full initial appointment object. Only returned when `includeInitialAppointments=1` is passed. |
| `recurringTicket` | object | The recurring ticket template associated with this subscription, defining the line items for each recurring visit. |
| `addOns` | array | Array of add-on objects associated with the initial appointment. |
| `leadID` | int | Primary key of the lead record (if this subscription is or was a lead). |
| `leadDateAdded` | datetime | Timestamp when the lead was originally created. |
| `leadUpdated` | datetime | Timestamp when the lead was last modified. |
| `leadAddedBy` | int | Employee ID who created the lead. |
| `leadSourceID` | int | Source ID indicating how the lead was acquired (e.g., web form, referral). |
| `leadSource` | string | Human-readable description of the lead source. |
| `leadStatus` | int | Lead status code. `0` = Open, `1` = Won, `2` = Lost, `3` = Void, `4` = On Hold. |
| `leadStatusText` | string | Human-readable lead status text. |
| `leadStageID` | int | Pipeline stage ID for the lead. |
| `leadStage` | string | Description of the lead stage. "Not Set" if `stageID = 0`. |
| `leadAssignedTo` | int | Employee ID to whom the lead is assigned for follow-up. |
| `leadDateAssigned` | datetime | Timestamp when the lead was assigned to an employee. |
| `leadValue` | decimal | Estimated monetary value of the lead. |
| `leadDateClosed` | datetime | Timestamp when the lead was closed (won or lost). |
| `leadLostReason` | string | Lost reason ID if the lead was marked as lost. |
| `leadLostReasonText` | string | Human-readable description of the lost reason. |
| `sourceID` | int | Subscription-level source ID (distinct from the lead source). |
| `source` | string | Human-readable subscription source description. |
| `subSourceID` | int | Subscription sub-source ID for more granular source tracking. |
| `subSource` | string | Human-readable subscription sub-source description. |
| `annualRecurringServices` | int | Number of recurring services expected per year, not counting the initial service. |
| `unitIDs` | array | Array of unit IDs for multi-unit customers. Defaults to all units unless specific units have been selected. |
| `regionID` | int | Region ID for geographic routing and reporting. |
| `initialInvoice` | string | When the initial invoice is generated: `INITIAL_COMPLETION`, `SIGNED_AGREEMENT`, `INITIAL_BILLING_DATE`, or `CUSTOM_SCHEDULE`. |
| `initialBillingDate` | datetime | Specific date for initial invoice generation when `initialInvoice = INITIAL_BILLING_DATE`. |
| `renewalFrequency` | int | How often the subscription is due for renewal, in days. Default is `360`. |
| `renewalDate` | datetime | The next renewal date for this subscription. |
| `customDate` | datetime | Custom next appointment date, overriding the calculated schedule. |
| `sentriconConnected` | int | `1` if the subscription is connected to Sentricon baiting system, `0` otherwise. |
| `sentriconSiteID` | string | Sentricon site identifier, or null if not connected. |
| `sentriconAnniversaryDate` | date | Sentricon anniversary date, used for renewal tracking. Null if the subscription has no Sentricon record. |
| `seasonalStart` | date | Start date for seasonal subscriptions. `0000-00-00` if not seasonal. |
| `seasonalEnd` | date | End date for seasonal subscriptions. `0000-00-00` if not seasonal. |
| `nextBillingDate` | date | Next scheduled billing date for this subscription. |
| `maxMonthlyCharge` | decimal | Maximum monthly charge cap for the subscription. |
| `expirationDate` | date | Expiration date for the subscription agreement. |
| `lastAppointment` | date | Date of the last completed appointment for this subscription. |
| `templateType` | string | The template type of the associated service type (e.g., `SERVICE_TYPE`, `SERVICE_PLAN_TYPE`, `SERVICE_ROUND_TYPE`). |
| `parentID` | int | The subscription ID of the parent service plan, if this subscription is a service round within a plan. |
| `duration` | int | Default duration of service appointments in minutes. |
| `preferredDays` | int | Preferred day of the week for appointments. Empty = no preference, `0` = Sunday through `6` = Saturday. |
| `preferredStart` | string | Preferred appointment window start time (e.g., `08:00:00`). |
| `preferredEnd` | string | Preferred appointment window end time (e.g., `17:00:00`). |
| `callAhead` | int | Number of minutes before the appointment to call the customer ahead. |
| `autopayPaymentProfileID` | int | Payment profile ID used for autopay on this subscription. |
| `billingTermsDays` | int | Net billing terms in days (e.g., Net 30). |
| `onHold` | int | `1` if the subscription is currently on hold, `0` otherwise. |
| `customScheduleID` | int | ID of a pre-defined custom schedule template for services. |
| `includedInitialOnCustomSchedule` | int | Whether the initial service is included on the custom schedule. `1` = included, `0` = excluded. Matches the "Include Initial On Custom Schedule" option on the customer card. Only has an effect when `frequency = -3` (Custom Schedule); it may hold a leftover non-zero value on other frequencies, which you can ignore. |
| `capacityEstimate` | int | Capacity estimate value for resource planning. |
| `autoSchedule` | int | Auto-schedule behavior for forecasted appointments. `-1` = Due Date Method, `0` = No auto-schedule, `1` = Next appointment, `&gt;1` = Next X appointments. |

## 15. Error Handling

All error responses share a consistent envelope:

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

### Common Error Scenarios

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint or the referenced entity. |
| `400` | A required parameter is missing or has an invalid value (e.g., invalid `initialInvoice` option, incorrect `preferredStart` format). |
| `404` | Subscription, customer, or service type not found for the supplied identifier. |
| `500` | Internal server error — contact FieldRoutes support. |

### Subscription-Specific Errors

| Error Message | Cause |
| --- | --- |
| `Customer X does not belong to office Y.` | The `customerID` or `billToAccountID` does not belong to the office associated with your API credentials. |
| `Service X does not belong to office Y.` | The `serviceID` does not exist in the office. |
| `serviceID [X] is not the correct service type template for creating a subscription.` | The service type's `templateType` is not `SERVICE_TYPE`. Only standard service types can be used to create subscriptions directly. |
| `Initial invoice X is not a valid option name.` | The `initialInvoice` value is not one of the allowed options. |
| `A lead cannot be converted into an inactive subscription.` | Attempted to set `active = 0` on a subscription currently in lead status (`-3`). |
| `An inactive subscription cannot be reverted into a lead.` | Attempted to set `active = -3` on a frozen subscription (`0`). |
| `This subscriptionID is not a lead.` | Attempted to update lead properties on a subscription that does not have an associated lead record. |
| `Could not resolve subscriptionLink.` | The provided `subscriptionLink` does not match any subscription in the system. |
| `Invalid format for preferredStart` | The `preferredStart` value does not match `HH:MM:SS` format. |

## 16. Full Examples

### Search Active Subscriptions for a Customer

```
## Request
POST /api/subscription/search HTTP/1.1
Host: mycompany.fieldroutes.com
Content-Type: application/json
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY

{
  "customerIDs": [5432],
  "active": [1],
  "includeData": 1
}

## Response
{
  "params": { /* echoed request parameters */ },
  "tokenUsage": { "requestsReadToday": "1", ... },
  "tokenLimits": {
    "limitReadRequestsPerMinute": 60,
    "limitReadRequestsPerDay": 3000,
    "limitWriteRequestsPerMinute": 60,
    "limitWriteRequestsPerDay": 3000
  },
  "requestAction": "search",
  "endpoint": "subscription",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "subscriptionIDs": [101, 102],
  "propertyName": "subscriptionIDs"
}}
```

### Create a New Subscription

```
## Request
POST /api/subscription/create HTTP/1.1
Host: mycompany.fieldroutes.com
Content-Type: application/json
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY

{
  "customerID": 5432,
  "serviceID": 10,
  "frequency": 90,
  "billingFrequency": -1,
  "preferredTech": 25,
  "preferredDays": 3,
  "preferredStart": "08:00:00",
  "preferredEnd": "12:00:00",
  "serviceCharge": 89,
  "initialCharge": 149,
  "sourceID": 5,
  "agreementLength": 12
}

## Response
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

### Create a Subscription as a Lead

```
## Request
POST /api/subscription/create HTTP/1.1
Host: mycompany.fieldroutes.com
Content-Type: application/json
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY

{
  "customerID": 5432,
  "serviceID": 10,
  "convertToLead": 1,
  "leadValue": 500
}

## Response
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

### Update a Subscription (Freeze)

```
## Request
POST /api/subscription/update HTTP/1.1
Host: mycompany.fieldroutes.com
Content-Type: application/json
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY

{
  "subscriptionID": 1001,
  "active": 0
}

## Response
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

### Convert a Lead to Active Subscription

```
## Request
POST /api/subscription/updateLeadStage HTTP/1.1
Host: mycompany.fieldroutes.com
Content-Type: application/json
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY

{
  "subscriptionID": 1004,
  "status": 1
}

## Response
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

### Add an Initial Add-On

```
## Request
POST /api/subscription/createInitialAddOn HTTP/1.1
Host: mycompany.fieldroutes.com
Content-Type: application/json
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY

{
  "subscriptionID": 1001,
  "productID": 42,
  "amount": 25.00,
  "quantity": 2,
  "description": "Rodent+Bait+Station"
}

## Response
{
  "params": { /* echoed request parameters */ },
  "tokenUsage": { "requestsReadToday": "1", ... },
  "tokenLimits": {
    "limitReadRequestsPerMinute": 60,
    "limitReadRequestsPerDay": 3000,
    "limitWriteRequestsPerMinute": 60,
    "limitWriteRequestsPerDay": 3000
  },
  "requestAction": "createInitialAddOn",
  "endpoint": "subscription",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the subscriptionID of the affected record
  "propertyName": "result"
}}
```

### Bulk Replace Initial Add-Ons

```
## Request
POST /api/subscription/setInitialAddOns HTTP/1.1
Host: mycompany.fieldroutes.com
Content-Type: application/json
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY

{
  "subscriptionID": 1001,
  "addons[0][productID]": 42,
  "addons[0][amount]": 25.00,
  "addons[0][quantity]": 2,
  "addons[1][productID]": 55,
  "addons[1][amount]": 15.00,
  "addons[1][quantity]": 1
}

## Response
{
  "params": { /* echoed request parameters */ },
  "tokenUsage": { "requestsReadToday": "1", ... },
  "tokenLimits": {
    "limitReadRequestsPerMinute": 60,
    "limitReadRequestsPerDay": 3000,
    "limitWriteRequestsPerMinute": 60,
    "limitWriteRequestsPerDay": 3000
  },
  "requestAction": "setInitialAddOns",
  "endpoint": "subscription",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the subscriptionID of the affected record
  "propertyName": "result"
}}
```
