---
title: "Customers"
slug: "customers"
updated: 2026-10-16T22:29:01Z
published: 2026-10-16T22:29:01Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/customers"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Customers

FR
    FieldRoutes

# Customers API Reference

Create, retrieve, update, and search customer records. Manage customer payment profiles for credit card and ACH processing.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Customers API provides full lifecycle management for customer records in FieldRoutes. A **customer** represents a person or business that receives pest control, lawn care, or other field services. Each customer belongs to an office and carries service address details, billing information, contact preferences, tax configuration, and balance data.

Common use-cases include:

- Syncing customer records from an external CRM or lead-capture system into FieldRoutes.
- Searching for customers by status, date range, balance age, or geographic location for reporting dashboards.
- Updating billing addresses, auto-pay settings, or contact preferences in bulk from a portal integration.
- Creating or updating tokenized payment profiles (credit card or ACH) for recurring billing.
- Retrieving customer data with nested subscriptions, flags, cancellation reasons, or portal login links.

**Tip**
    Use the `includeData=1` parameter on `/search` to retrieve full customer records in a single request instead of making separate `/getData` calls. This is limited to 1,000 records per request.
  **Office Scope**
    API credentials are scoped to one or more offices. Customers outside your authorized offices will not appear in search results and cannot be modified.
  **Deleted Customers and Negative `officeID`**
    When a customer is deleted, FieldRoutes soft-deletes the customer and its related records by negating their `officeID` (for example, office `5` becomes `-5`). A negative `officeID` therefore indicates the record belongs to a deleted customer; such records are excluded from normal office-scoped queries.
  **Legacy Lead Status (`status = -3`)**
    In older accounts you may encounter customers with `status = -3`, which marked the customer record itself as a **lead**. This was the original customer-level lead model used before leads were moved to the subscription level (pre-2018). New customers are never assigned this status, and the `active` search filter only accepts `0` and `1` — but the raw value can still appear in the `status` field of legacy data. Because the API maps any non-active status to "Inactive", such records return `statusText` = "Inactive". Current lead tracking is handled on the subscription record (`active = -3`); see the Subscriptions API.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/customer/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/customer/search HTTP/1.1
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

The following fields are returned in full Customer records via `/getData` or when `includeData=1` is passed to `/search`.

### 3.1 Core Customer Fields

| Field | Type | Description |
| --- | --- | --- |
| `customerID` | int | Unique primary key identifying this customer record. |
| `officeID` | int | The FieldRoutes office that owns and manages this customer. A negative value (e.g. `-5`) indicates the record belongs to a deleted customer. |
| `fname` | string | Customer's first name. |
| `lname` | string | Customer's last name. |
| `companyName` | string | Business or company name, if the customer is a commercial account. |
| `spouse` | string | Spouse or alternate contact name(s), aggregated from additional contacts of type "SERVICE" or "SERVICE_BILLING". |
| `commercialAccount` | int | Whether this is a commercial account. `0` = residential, `1` = commercial. |
| `status` | int | Account status. `1` = Active, `0` = Inactive. A legacy value of `-3` = Lead may appear in older customer records (see *Legacy Lead Status* above). **Note:** this field is named `status` in responses but `active` in search request parameters — they refer to the same value. |
| `statusText` | string | Human-readable status label: "Active" when `status = 1`, otherwise "Inactive". Note that legacy lead records (`status = -3`) therefore return "Inactive" here. |
| `email` | string | Primary email address used for correspondence and invoicing. |
| `phone1` | string | Primary phone number (10 digits, numbers only). |
| `ext1` | string | Extension for the primary phone number. |
| `phone2` | string | Secondary phone number (10 digits, numbers only). |
| `ext2` | string | Extension for the secondary phone number. |

### 3.2 Service Address Fields

| Field | Type | Description |
| --- | --- | --- |
| `address` | string | Street address where services are performed. |
| `city` | string | City of the service address. |
| `state` | string | Two-letter state abbreviation of the service address. |
| `zip` | string | ZIP or postal code of the service address. |
| `lat` | float | Latitude coordinate of the service address (geocoded). |
| `lng` | float | Longitude coordinate of the service address (geocoded). |
| `squareFeet` | int | Property square footage, used for pricing and treatment calculations. |
| `lotSize` | int | Lot size in square feet, used for lawn and exterior service pricing. |
| `county` | string | County name of the service address. |
| `regionID` | int | Region ID assigned to this customer for routing and territory management. |
| `mapCode` | string | Map code used for route planning. |
| `mapPage` | string | Map page reference for legacy routing systems. |

### 3.3 Billing Address Fields

Billing fields fall back to the service address when no separate billing address has been configured.

| Field | Type | Description |
| --- | --- | --- |
| `billToAccountID` | int | Customer ID of the billing account. `0` = bill to this customer's own account. |
| `billingCompanyName` | string | Company name on the billing account. Falls back to `companyName` if not explicitly set. |
| `billingFName` | string | First name on the billing account. Falls back to `fname` when not set. |
| `billingLName` | string | Last name on the billing account. Falls back to `lname` when not set. |
| `billingAddress` | string | Billing street address. Falls back to service `address`. |
| `billingCity` | string | Billing city. Falls back to service `city`. |
| `billingState` | string | Billing state. Falls back to service `state`. |
| `billingZip` | string | Billing ZIP code. Falls back to service `zip`. |
| `billingCountryID` | string | Two-letter billing country code. Falls back to service country. |
| `billingPhone` | string | Billing phone number. Falls back to `phone1`. |
| `billingEmail` | string | Billing email address. Falls back to primary `email`. |

### 3.4 Financial & Payment Fields

| Field | Type | Description |
| --- | --- | --- |
| `aPay` | string | Auto-pay status: `"No"`, `"CC"` (credit card), or `"ACH"` (bank account). |
| `autoPayPaymentProfileID` | int | ID of the payment profile used for automatic recurring payments. `0` if auto-pay is not configured. |
| `balance` | decimal | Total outstanding balance across all invoices for this customer. |
| `balanceAge` | int | Number of days the customer has had any outstanding balance. `0` if no balance is owed. |
| `responsibleBalance` | decimal | Outstanding balance for which this customer is the responsible payer (relevant for master/sub-account structures). |
| `responsibleBalanceAge` | int | Number of days the responsible balance has been outstanding. |
| `agingDate` | date | Date when the current outstanding balance began accruing. |
| `responsibleAgingDate` | date | Date when the responsible balance began accruing. |
| `paidInFull` | int | Flag indicating whether this customer prefers to pay in advance. `1` = yes. |
| `maxMonthlyCharge` | decimal | Maximum monthly charge cap configured for this customer. |
| `preferredBillingDate` | int | Preferred day of the month for billing (1-31). |
| `paymentHoldDate` | date | Date until which automatic payment collection is paused. |
| `mostRecentCreditCardLastFour` | string | Last four digits of the most recently used credit card. |
| `mostRecentCreditCardExpirationDate` | string | Expiration date of the most recently used credit card (MM/YYYY format). |

### 3.5 Tax Configuration Fields

| Field | Type | Description |
| --- | --- | --- |
| `taxRate` | decimal | Combined tax rate applied to this customer's invoices. |
| `stateTax` | decimal | State-level tax rate component. |
| `cityTax` | decimal | City-level tax rate component. |
| `countyTax` | decimal | County-level tax rate component. |
| `districtTax` | decimal | Primary district tax rate component. |
| `districtTax1` – `districtTax5` | decimal | Additional district-level tax rate components (up to 5 districts). |
| `districtCode1` – `districtCode5` | decimal | Tax jurisdiction district codes for each district tax slot. |
| `customTax` | decimal | Custom tax rate override for this customer. |
| `zipTaxID` | int | Reference ID for the ZIP-based tax lookup record used by the automated tax system. |

### 3.6 Metadata & Preference Fields

| Field | Type | Description |
| --- | --- | --- |
| `addedByID` | int | Employee ID of the user who originally created this customer record. |
| `dateAdded` | datetime | Timestamp when the customer record was created. |
| `dateCancelled` | datetime | Timestamp when the customer was cancelled. Returns `0000-00-00 00:00:00` if never cancelled. |
| `dateUpdated` | datetime | Timestamp of the most recent modification to this record. |
| `sourceID` | int | ID of the lead/subscription source (e.g., "Web Lead", "Referral") from the first subscription. |
| `source` | string | Human-readable name of the subscription source. |
| `customerSourceID` | string | Customer-level source ID (from Admin > Preferences > Customer Sources). |
| `customerSource` | string | Human-readable customer source name. |
| `customerSubSourceID` | int | Customer sub-source ID for more granular source tracking. |
| `customerSubSource` | string | Human-readable customer sub-source description. |
| `preferredTechID` | int | Employee ID of the customer's preferred technician for scheduling. |
| `specialScheduling` | string | Free-text scheduling notes or instructions for this customer. |
| `notes` | string | General notes for the customer record. |
| `smsReminders` | int | Whether the customer opts in to SMS appointment reminders. `1` = enabled. |
| `isSMSOptedOut` | int | Whether the customer's primary phone number has opted out of SMS (e.g. replied STOP). Independent of `smsReminders`, which only reflects the customer's reminder preference, not carrier opt-out status. |
| `phoneReminders` | int | Whether the customer opts in to phone call reminders. `1` = enabled. |
| `emailReminders` | int | Whether the customer opts in to email reminders. `1` = enabled. |
| `customerLink` | string | External system identifier, typically the primary key from an integrated third-party application. |
| `customerNumber` | string | Legacy customer number, often the ID imported from a previous system. |
| `masterAccount` | string | Customer ID of the master account if this customer belongs to a connected-property group. `0` if standalone. |
| `subscriptionIDs` | int | Array of subscription IDs attached to this customer. |
| `useStructures` | int | Whether this customer uses the structures feature. `1` = structure customer. |
| `isMultiUnit` | int | Whether this customer is a multi-unit property (e.g., apartment complex). `1` = multi-unit. |
| `divisionID` | int | Division ID for multi-division office configurations. |
| `subPropertyTypeID` | int | Sub-property type ID for categorizing property types. |
| `subPropertyType` | string | Human-readable sub-property type description. |
| `salesmanAPay` | int | Sales representative auto-pay customer flag. |
| `purpleDragon` | int | Purple Dragon customer flag (office-specific custom flag). |
| `termiteMonitoring` | int | Switch-over / termite monitoring customer flag. |
| `pendingCancel` | int | Whether the customer has a pending cancellation flag. `1` = pending cancel. |

## 10. Error Handling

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
  "requestAction": "updatePaymentProfile",
  "endpoint": "customer",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the customerID of the affected record
  "propertyName": "result"
}}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint or the requested customer's office. |
| `400` | A required parameter is missing, has an invalid value, or fails validation (e.g., "Customer X does not belong to office Y"). |
| `404` | Customer not found for the supplied `customerID`. |
| `500` | Internal server error — contact FieldRoutes support. |

### Common Validation Errors

| Error Message | Cause |
| --- | --- |
| `Customer X does not belong to office Y` | The `customerID` or `billToAccountID` belongs to a different office than your API credentials. |
| `Employee X does not belong to office Y` | The specified `employeeID` is not associated with your authorized office. |

## 11. Full Examples

### Search for Active Customers in a ZIP Code

```
## Request
POST /api/customer/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "active": 1,
  "zip": 75201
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
  "endpoint": "customer",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "customerIDs": [101, 102],
  "propertyName": "customerIDs"
}}
```

### Create a New Residential Customer

```
## Request
POST /api/customer/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "fname": "Jane",
  "lname": "Doe",
  "address": "789 Maple Drive",
  "city": "Dallas",
  "state": "TX",
  "zip": 75201,
  "phone1": 5559876543,
  "email": "jane.doe@example.com",
  "aPay": 1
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
  "endpoint": "customer",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the customerID of the affected record
  "propertyName": "result"
}}
```

### Get Customer Data with Subscriptions and Flags

```
## Request
POST /api/customer/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "includeSubscriptions": 1,
  "includeCustomerFlag": 1,
  "customerIDs": [10501, 10502]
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
  "endpoint": "customer",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "customers": [
    {
      "customerID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "customers"
}}
```

### Update Customer Billing Address and Auto-Pay

```
## Request
POST /api/customer/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "customerID": 10501,
  "billingAddress": "456 Elm Street",
  "billingCity": "Austin",
  "billingState": "TX",
  "billingZip": 73301,
  "aPay": 2,
  "autoPayPaymentProfileID": 4501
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
  "endpoint": "customer",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the customerID of the affected record
  "propertyName": "result"
}}
```

### Create a Payment Profile (Braintree)

```
## Request
POST /api/customer/createPaymentProfile HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "customerID": 10501,
  "CreditCardToken": "nonce_from_braintree_client",
  "CreditCardTokenID": "token_id_from_braintree"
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
  "requestAction": "createPaymentProfile",
  "endpoint": "customer",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the customerID of the affected record
  "propertyName": "result"
}}
```

### Search Customers with Outstanding Balance Over 30 Days

```
## Request
POST /api/customer/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "active": 1,
  "balanceAge[operator]": "",
  "balanceAge[value]": 30,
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
  "endpoint": "customer",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "customerIDs": [101, 102],
  "propertyName": "customerIDs"
}}
```
