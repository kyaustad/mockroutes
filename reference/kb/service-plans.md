---
title: "Service Plans"
slug: "service-plans"
updated: 2026-10-16T22:29:39Z
published: 2026-10-16T22:29:39Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/service-plans"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Service Plans

FR
    FieldRoutes

# Service Plans API Reference

Search, retrieve, create, update, and manage service plan subscriptions and their lead stages.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The **Service Plans** API manages service plan subscriptions — a specialised subscription type built on the `SERVICE_PLAN_TYPE` template. A service plan groups a parent subscription with one or more child *service plan rounds*, each representing an individual scheduled service within the plan's cycle. The parent plan controls billing, scheduling, and agreement terms; rounds inherit configuration from the parent and track individual service delivery.

Service plans differ from regular subscriptions in several key ways: they have defined billing cycles with start and end dates, annual value tracking per cycle, an explicit `endBillingDate`, and a linked set of service plan round IDs. When retrieving service plan data, the response automatically includes the `servicePlanRoundIDs` field listing all child round subscriptions.

Common use-cases include:

- Listing all active service plans for a customer to display on their account detail page.
- Creating a new service plan subscription when a sales representative closes a multi-service deal.
- Updating billing frequency, preferred technician, or agreement terms on an existing service plan.
- Transitioning a service plan lead through pipeline stages and converting it to an active subscription.

**Tip**
    Service plans are filtered to only return subscriptions whose service type has `templateType = 'SERVICE_PLAN_TYPE'`. Regular subscriptions (with `templateType = 'SERVICE_TYPE'`) are managed through the `/api/subscription/` endpoints instead.
  **Service Type Validation**
    When creating a service plan, the `serviceID` provided must reference a service type with `templateType = 'SERVICE_PLAN_TYPE'`. Attempting to create a plan with a regular service type will result in a validation error.
  **Deleted Customers and Negative `officeID`**
    When a customer is deleted, FieldRoutes soft-deletes the customer and its related records by negating their `officeID` (for example, office `5` becomes `-5`). A negative `officeID` therefore indicates the record belongs to a deleted customer; such records are excluded from normal office-scoped queries.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/servicePlan/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/servicePlan/search HTTP/1.1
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

Service plan records extend the standard subscription data model with additional cycle and billing fields. The following fields are returned in full service plan records.

### 3.1 Core Subscription Fields

| Field | Type | Description |
| --- | --- | --- |
| `subscriptionID` | int | Primary key. Unique identifier for the service plan subscription. |
| `customerID` | int | The customer who owns this service plan. |
| `billToAccountID` | int | Billing account for invoices. `0` = default customer account. |
| `officeID` | int | The FieldRoutes office that manages this service plan. A negative value (e.g. `-5`) indicates the record belongs to a deleted customer. |
| `dateAdded` | datetime | Date/time this service plan was created or sold. |
| `active` | int | `1` = active, `0` = frozen/cancelled, `-3` = lead. |
| `activeText` | string | Friendly text: "Active" or "Frozen". |
| `serviceID` | int | The service type ID (must be a `SERVICE_PLAN_TYPE` template). |
| `serviceType` | string | Friendly description of the service type. |
| `initialQuote` | double | Retail quoted price for the initial service. |
| `initialDiscount` | double | Discount applied to the initial service. |
| `initialServiceTotal` | double | Net amount (initialQuote - initialDiscount). Does not include add-ons. |
| `recurringCharge` | double | Subtotal of the recurring ticket template. |
| `contractValue` | decimal | Total contract value: initial total + (recurring services x recurring charge). |
| `annualRecurringValue` | decimal | Annualised recurring revenue calculated from billing frequency and charge. |
| `billingFrequency` | int | Invoice generation frequency. `0` / `-1` = after each service. `"CUSTOM"` when set to custom schedule. |
| `frequency` | int | Service scheduling frequency in days. `0` = one-time, `-1` = as needed, `"CUSTOM"` = custom schedule. |
| `followupService` | int | Days after initial service to schedule the first recurring service. |
| `agreementLength` | decimal | Contract/agreement length in months. |
| `nextService` | datetime | When the next service is due. |
| `lastCompleted` | datetime | When the last service was completed. |
| `soldBy` | int | Employee ID credited for the sale. |
| `soldBy2` | int | Additional employee credited for the sale. |
| `soldBy3` | int | Additional employee credited for the sale. |
| `preferredTech` | int | Employee ID of the preferred technician. `0` = no preference. |
| `addedBy` | int | Employee ID who added the subscription. |
| `initialAppointmentID` | int | The initial service appointment ID. |
| `initialStatus` | int | Status of the initial appointment. |
| `initialStatusText` | string | Friendly text: "No Appointment", "Completed", "Pending", "No Show", or "Cancelled". |
| `dateCancelled` | datetime | Date the plan was cancelled (`0000-00-00 00:00:00` if not cancelled). |
| `dateUpdated` | datetime | Timestamp of the last update. |
| `subscriptionLink` | string | External subscription link for import/integration. |
| `poNumber` | string | Purchase order number. |
| `appointmentIDs` | string | Comma-separated list of all appointment IDs for this plan. |
| `completedAppointmentIDs` | string | Comma-separated list of completed appointment IDs. |
| `cxlNotes` | string | Cancellation notes (concatenated if multiple). |
| `cancelledBy` | int | Employee ID who cancelled the plan. `0` = system. |
| `sourceID` | int | Subscription source ID. |
| `source` | string | Subscription source description. |
| `subSourceID` | int | Subscription sub-source ID. |
| `subSource` | string | Subscription sub-source description. |
| `annualRecurringServices` | int | Number of recurring services per year (excluding initial). |
| `contractAdded` | datetime | Date the last contract was added. |
| `yifDiscount` | double | Discount for paying a year in advance. |
| `nextAppointmentDueDate` | datetime | Due date of the next pending appointment. |
| `recurringTicket` | object | The recurring ticket template associated with this plan. |
| `addOns` | array | Add-on objects associated with the initial appointment. |
| `initialAppointment` | object | Initial appointment object (when `includeInitialAppointments=1`). |

### 3.2 Service Plan-Specific Fields

These fields are unique to service plans and are not present on regular subscriptions.

| Field | Type | Description |
| --- | --- | --- |
| `nextServicePlanRoundID` | int | The `servicePlanRoundID` of the next upcoming service round within this plan. |
| `endBillingDate` | date | Date of the last invoice for this service plan. Controls when billing stops. |
| `cycleStartDate` | date | Start date of the first service round in the current billing cycle. |
| `cycleEndDate` | date | End date of the last service round in the current billing cycle. |
| `cycleAnnualValue` | float | The annual value calculated for the current cycle. |
| `servicePlanRoundIDs` | string | Comma-separated list of child subscription IDs representing individual service plan rounds. Returned by the `getData` endpoint. |

### 3.3 Lead Fields

When a service plan has `active = -3`, it is treated as a lead. The following lead-specific fields are included in the response.

| Field | Type | Description |
| --- | --- | --- |
| `leadID` | int | Primary key of the lead record. |
| `leadDateAdded` | datetime | Time the lead was created. |
| `leadUpdated` | datetime | Time the lead was last updated. |
| `leadAddedBy` | int | Employee ID who created the lead. |
| `leadSourceID` | int | Lead source ID. |
| `leadSource` | string | Lead source description. |
| `leadStatus` | int | Lead status: `0` = Open, `1` = Won, `2` = Lost, `3` = Void, `4` = On Hold. |
| `leadStatusText` | string | Friendly lead status text. |
| `leadStageID` | int | Lead pipeline stage ID. |
| `leadStage` | string | Lead stage description ("Not Set" when `stageID = 0`). |
| `leadAssignedTo` | int | Employee ID to whom the lead is assigned. |
| `leadDateAssigned` | datetime | Time the lead was assigned. |
| `leadValue` | decimal | Monetary value of the lead. |
| `leadDateClosed` | datetime | Time the lead was closed. |
| `leadLostReason` | string | Lead lost reason ID. |
| `leadLostReasonText` | string | Lead lost reason description. |

## 9. Error Handling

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
  "endpoint": "servicePlan",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the subscriptionID of the affected record
  "propertyName": "result"
}}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint or the requested office. |
| `400` | A required parameter is missing or has an invalid value. |
| `404` | Subscription not found for the supplied identifier. |
| `500` | Internal server error — contact FieldRoutes support. |

### Common Error Messages

| Error Message | Cause |
| --- | --- |
| `Customer {id} does not belong to office {id}.` | The `customerID` or `billToAccountID` is not associated with the authenticated office. |
| `Service {id} does not belong to office {id}.` | The `serviceID` is not configured for the authenticated office. |
| `serviceID [{id}] is not the correct service type template for creating a service plan.` | The provided `serviceID` has `templateType` other than `SERVICE_PLAN_TYPE`. |
| `Subscription {id} does not belong to office {id}.` | The `subscriptionID` is not associated with the authenticated office (on update/updateLeadStage). |
| `Initial invoice {value} is not a valid option name.` | The `initialInvoice` value is not one of the allowed enum values. |
| `Invalid format for preferredStart` | The `preferredStart` value does not match `HH:MM:SS` format. |
| `Invalid format for preferredEnd` | The `preferredEnd` value does not match `HH:MM:SS` format. |
| `This subscriptionID is not a lead.` | Attempted to update lead-specific fields on a non-lead subscription. |
| `Could not resolve subscriptionLink.` | The `subscriptionLink` could not be matched to a subscription. |
| `subscriptionID must be positive.` | A negative `subscriptionID` was provided to `updateLeadStage`. |

## 10. Full Examples

### Search for Active Service Plans by Customer

```
## Request
POST /api/servicePlan/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "includeData": 1,
  "customerIDs": [12345],
  "active": [1]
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
  "endpoint": "servicePlan",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "servicePlanIDs": [101, 102],
  "propertyName": "servicePlanIDs"
}}
```

### Create a New Service Plan

```
## Request
POST /api/servicePlan/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "serviceID": 42,
  "customerID": 12345,
  "active": 1,
  "billingFrequency": 30,
  "frequency": 90,
  "agreementLength": 12,
  "preferredTech": 55,
  "endBillingDate": "2027-04-01",
  "initialInvoice": "INITIAL_COMPLETION"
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
  "endpoint": "servicePlan",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the subscriptionID of the affected record
  "propertyName": "result"
}}
```

### Update a Service Plan

```
## Request
POST /api/servicePlan/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "subscriptionID": 5001,
  "billingFrequency": 60,
  "preferredTech": 77,
  "agreementLength": 24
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
  "endpoint": "servicePlan",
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
POST /api/servicePlan/updateLeadStage HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "subscriptionID": 5002,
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
  "endpoint": "servicePlan",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the subscriptionID of the affected record
  "propertyName": "result"
}}
```

### Get Service Plan Data with Cancellation Reasons

```
## Request
POST /api/servicePlan/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "includeCancellationReason": 1,
  "subscriptionIDs": [5001, 5002]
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
  "requestAction": "get",
  "endpoint": "servicePlan",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "servicePlans": [
    {
      "subscriptionID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "servicePlans"
}}
```

### Search Service Plans by Cycle Date Range

```
## Request — find all plans with cycles starting in Q2 2026
POST /api/servicePlan/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "cycleStartDate": "2026-04-01",
  "active": [1]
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
  "endpoint": "servicePlan",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "servicePlanIDs": [101, 102],
  "propertyName": "servicePlanIDs"
}}
```
