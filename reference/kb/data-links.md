---
title: "Data Links"
slug: "data-links"
updated: 2026-10-16T22:29:02Z
published: 2026-10-16T22:29:02Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/data-links"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Data Links

FR
    FieldRoutes

# Data Links API Reference

Map external system identifiers to FieldRoutes entities with flexible key-value data storage.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The **Data Links** API provides a flexible mapping layer between FieldRoutes entities (customers, subscriptions, tickets, etc.) and external system identifiers. Each data link record associates a FieldRoutes primary key (`dataLinkKey`) with an optional external alias (`dataLinkAlias`) and an arbitrary JSON data payload (`dataLink`), scoped to a specific model type (`dataLinkType`).

This endpoint is essential for integrations that need to maintain cross-references between FieldRoutes and third-party systems such as CRMs, accounting platforms, or custom portals.

Common use-cases include:

- Storing an external CRM ID against a FieldRoutes customer record so sync operations can look up either side of the mapping.
- Attaching metadata from a third-party system (e.g., an ERP order reference or timestamp) to a subscription or ticket via the `dataLink` JSON payload.
- Looking up a FieldRoutes entity by its external alias to drive bi-directional webhook integrations.
- Building an integration audit trail by recording external system state alongside FieldRoutes entity references.

**Tip**
    The `dataLinkAlias` must be unique per `dataLinkType`. Use it as your external system's primary key to enable fast lookups in either direction. The `dataLink` field accepts arbitrary JSON, making it ideal for storing integration-specific metadata without schema changes.
  **Inline DataLink Creation**
    You can embed a `dataLink` parameter directly in *create* or *update* calls to other endpoints (e.g. `/api/customer/create`) and the DataLink record will be written atomically alongside the primary record. See [Example 7](/apidocs/data-links#examples) for a demonstration.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/dataLink/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/dataLink/search HTTP/1.1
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

The following fields are returned in full Data Link records when `includeData=1` is passed to the search endpoint.

| Field | Type | Description |
| --- | --- | --- |
| `dataLinkID` | int | Unique primary key of the data link record. |
| `officeID` | int | The FieldRoutes office that owns this data link. Automatically set to the authenticated office on creation. This is the owning office; it is not used as a deleted-customer or global marker. |
| `dataLinkAlias` | string | External identifier from a third-party system (e.g., an external CRM ID). Must be unique within a given `dataLinkType`. Can be null. |
| `dataLinkType` | string | The FieldRoutes model type this link is associated with. Must be a valid API model name (e.g., `customer`, `ticket`, `subscription`). The `customerFlag` type is not allowed. |
| `dataLinkKey` | int | The FieldRoutes primary key ID of the linked entity (e.g., a `customerID`, `subscriptionID`, or `ticketID`). |
| `dataLink` | text (JSON) | Arbitrary JSON data payload stored alongside the link. Use this to persist integration metadata, timestamps, or external state. Stored as a JSON-encoded string. |
| `dateCreated` | datetime | Timestamp when the data link was created. |
| `dateUpdated` | datetime | Timestamp of the last update to this data link. |

**Uniqueness Constraints**
    The combination of `dataLinkType` + `dataLinkKey` must be unique — you cannot create two data links for the same FieldRoutes entity and model type. Similarly, `dataLinkAlias` must be unique within a given `dataLinkType`.
  

### Valid `dataLinkType` Values

Any endpoint that maps to a single FieldRoutes model can be used as a `dataLinkType`. The complete list is below, grouped by category.

**Excluded: `customerFlag`**
    `customerFlag` cannot be used as a `dataLinkType`. It aggregates data from multiple underlying models rather than mapping to a single entity, so there is no stable primary key to link against.
  

| Value | Category | Links to entity (primary key) |
| --- | --- | --- |
| `customer` | Core CRM | Customer record (`customerID`) |
| `subscription` | Core CRM | Subscription (`subscriptionID`) |
| `bundleSubscription` | Core CRM | Bundle subscription (`bundleSubscriptionID`) |
| `ticket` | Core CRM | Service ticket (`ticketID`) |
| `ticketItem` | Core CRM | Line item on a ticket (`ticketItemID`) |
| `appointment` | Core CRM | Appointment (`appointmentID`) |
| `additionalContact` | Core CRM | Additional contact on a customer (`additionalContactID`) |
| `payment` | Payments & Finance | Payment record (`paymentID`) |
| `paymentProfile` | Payments & Finance | Stored payment profile (`paymentProfileID`) |
| `appliedPayment` | Payments & Finance | Applied payment allocation (`appliedPaymentID`) |
| `disbursement` | Payments & Finance | Disbursement record (`disbursementID`) |
| `disbursementItem` | Payments & Finance | Individual disbursement line item (`disbursementItemID`) |
| `chargeback` | Payments & Finance | Chargeback record (`chargebackID`) |
| `glAccount` | Payments & Finance | General ledger account (`glAccountID`) |
| `employee` | Employees & Field Ops | Employee (`employeeID`) |
| `employeeLocation` | Employees & Field Ops | Employee location ping (`employeeLocationID`) |
| `team` | Employees & Field Ops | Team (`teamID`) |
| `timeClock` | Employees & Field Ops | Time clock entry (`timeClockID`) |
| `timeClockCategory` | Employees & Field Ops | Time clock category (`timeClockCategoryID`) |
| `skill` | Employees & Field Ops | Skill definition (`skillID`) |
| `route` | Routing & Scheduling | Route (`routeID`) |
| `routeTemplate` | Routing & Scheduling | Route template (`routeTemplateID`) |
| `spot` | Routing & Scheduling | Route spot (`spotID`) |
| `appointmentReminder` | Routing & Scheduling | Appointment reminder (`appointmentReminderID`) |
| `onMyWayNotification` | Routing & Scheduling | On-my-way notification (`onMyWayNotificationID`) |
| `serviceType` | Service & Products | Service type definition (`serviceTypeID`) |
| `servicePlan` | Service & Products | Service plan (`servicePlanID`) |
| `servicePlanRound` | Service & Products | Service plan round (`servicePlanRoundID`) |
| `product` | Service & Products | Product (`productID`) |
| `chemical` | Service & Products | Chemical (`chemicalID`) |
| `chemicalUse` | Service & Products | Chemical usage record (`chemicalUseID`) |
| `applicationMethod` | Service & Products | Application method (`applicationMethodID`) |
| `insect` | Service & Products | Insect / pest type (`insectID`) |
| `document` | Documents & Notes | Document (`documentID`) |
| `contract` | Documents & Notes | Contract (`contractID`) |
| `note` | Documents & Notes | Note (`noteID`) |
| `changelog` | Documents & Notes | Changelog entry (`changelogID`) |
| `review` | Documents & Notes | Review (`reviewID`) |
| `diagram` | Documents & Notes | Diagram (`diagramID`) |
| `form` | Documents & Notes | Form (`formID`) |
| `genericFlag` | Flags & Lookups | Generic flag definition (`genericFlagID`) |
| `genericFlagAssignment` | Flags & Lookups | Generic flag assignment (`genericFlagAssignmentID`) |
| `cancellationReason` | Flags & Lookups | Cancellation reason (`cancellationReasonID`) |
| `appointmentCancellationReason` | Flags & Lookups | Appointment cancellation reason (`appointmentCancellationReasonID`) |
| `appointmentRescheduleReason` | Flags & Lookups | Appointment reschedule reason (`appointmentRescheduleReasonID`) |
| `customerSource` | Flags & Lookups | Customer source (`customerSourceID`) |
| `reserviceReason` | Flags & Lookups | Re-service reason (`reserviceReasonID`) |
| `contactType` | Flags & Lookups | Contact type (`contactTypeID`) |
| `collectionStage` | Flags & Lookups | Collection stage (`collectionStageID`) |
| `paymentPriority` | Flags & Lookups | Payment priority rule (`paymentPriorityID`) |
| `location` | Location & Infrastructure | Location (`locationID`) |
| `region` | Location & Infrastructure | Region (`regionID`) |
| `unit` | Location & Infrastructure | Unit / structure on a property (`unitID`) |
| `door` | Location & Infrastructure | Door-to-door canvassing door (`doorID`) |
| `knock` | Location & Infrastructure | Door knock record (`knockID`) |
| `group` | Location & Infrastructure | Group (`groupID`) |
| `task` | Tasks & Workflow | Task (`taskID`) |
| `office` | System & Admin | Office (`officeID`) |
| `accessControl` | System & Admin | Access control rule (`accessControlID`) |
| `license` | System & Admin | License record (`licenseID`) |
| `compassCustomer` | System & Admin | Compass customer mapping (`compassCustomerID`) |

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
  "requestAction": "delete",
  "endpoint": "dataLink",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the dataLinkID of the affected record
  "propertyName": "result"
}}
```

Business-logic rejections (e.g., duplicate alias, invalid model type) return HTTP `200` with `success: false` and a descriptive `error` message. Always check the `success` flag, not only the HTTP status.

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value (e.g., non-numeric ID, empty `dataLinkType`). |
| `409` | Conflict — a data link with the same `dataLinkType` + `dataLinkKey` or `dataLinkAlias` already exists. |
| `404` | No data link found for the supplied identifier. |
| `200` + `success:false` | Business rule violation — see the `error` field for details (e.g., invalid model type, duplicate alias, office ownership mismatch). |
| `500` | Internal server error — contact FieldRoutes support. |

### Common Validation Errors

| Condition | Message |
| --- | --- |
| Missing `dataLinkType` | `dataLinkType is required` |
| Invalid model type | `dataLinkType '&lt;value&gt;' is not a valid model.` |
| Using `customerFlag` as type | `Customer Flags can't create a dataLink` |
| Missing `dataLinkKey` | `dataLinkKey is required` |
| Duplicate `dataLinkKey` + `dataLinkType` | `Unable to create dataLink item, dataLinkKey and dataLinkType already exists` |
| Duplicate alias within model type | `The Alias &lt;alias&gt; already exists for the &lt;type&gt; model` |
| Office ownership mismatch on update/delete | `dataLinkID &lt;id&gt; does not belong to office &lt;officeID&gt;.` |
| Record not found for delete | `Unable to find record` |
| Missing key/alias for identification | `dataLinkKey or a dataLinkAlias is required` |

## 10. Full Examples

### Example 1: Create a Data Link for a Customer

```
## Request
POST /api/dataLink/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "dataLinkType": "customer",
  "dataLinkKey": 4520,
  "dataLinkAlias": "CRM-5001",
  "dataLink": "{"externalStatus":"active","syncedAt":"2026-04-06T12:00:00Z"}"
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
  "endpoint": "dataLink",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the dataLinkID of the newly created record
  "propertyName": "result"
}}
```

### Example 2: Search Data Links by Model Type and External Alias

```
## Request
POST /api/dataLink/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "dataLinkType": "customer",
  "dataLinkAlias": "CRM-5001",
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
  "endpoint": "dataLink",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "dataLinkIDs": [101, 102],
  "propertyName": "dataLinkIDs"
}}
```

### Example 3: Update a Data Link by External Alias (Upsert)

```
## Request — updates if found, creates if not
POST /api/dataLink/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "dataLinkType": "customer",
  "dataLinkAlias": "CRM-5001",
  "dataLink": "{"externalStatus":"inactive","syncedAt":"2026-04-06T18:30:00Z"}"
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
  "endpoint": "dataLink",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the dataLinkID of the affected record
  "propertyName": "result"
}}
```

### Example 4: Update a Data Link by FieldRoutes Key

```
## Request — identify by dataLinkType + dataLinkKey
POST /api/dataLink/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "dataLinkType": "subscription",
  "dataLinkKey": 7890,
  "dataLinkAlias": "ERP-ORD-1234",
  "dataLink": "{"erpOrderId":"ORD-1234","lastSync":"2026-04-06"}"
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
  "endpoint": "dataLink",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the dataLinkID of the affected record
  "propertyName": "result"
}}
```

### Example 5: Delete a Data Link by Primary Key

```
## Request
POST /api/dataLink/delete HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "dataLinkID": 201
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
  "requestAction": "delete",
  "endpoint": "dataLink",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```

### Example 6: Delete a Data Link by External Alias

```
## Request — identify by type + alias instead of primary key
POST /api/dataLink/delete HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "dataLinkType": "customer",
  "dataLinkAlias": "CRM-5001"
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
  "requestAction": "delete",
  "endpoint": "dataLink",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```

### Example 7: Create a Customer and Attach a Data Link in One Call

Pass a `dataLink` JSON parameter to any supported create/update endpoint (e.g. `/api/customer/create`) and the DataLink record will be written atomically alongside the primary record.

```
## Request – dataLink parameter on /api/customer/create
POST /api/customer/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "fname": "Jane",
  "lname": "Smith",
  "email": "jane@example.com",
  "dataLink": "{\"crmId\":\"CRM-00099\",\"source\":\"web-form\"}"
}

## Response
{
  "requestAction": "create",
  "endpoint": "customer",
  "success": true,
  "processingTime": "18 milliseconds",
  "count": 1,
  "customerID": 99001,
  "dataLinkID": 202   // automatically created alongside the customer
}}
```
