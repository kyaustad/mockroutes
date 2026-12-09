---
title: "Payment Profiles"
slug: "payment-profiles"
updated: 2026-10-16T22:29:28Z
published: 2026-10-16T22:29:28Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/payment-profiles"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Payment Profiles

FR
    FieldRoutes

# Payment Profiles API Reference

Create, retrieve, update, and delete customer payment profiles for credit card and ACH payment methods across multiple payment gateways.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Payment Profiles API manages **customer payment instruments** stored in FieldRoutes. A payment profile represents either a **credit card** (tokenized via a supported gateway) or an **ACH bank account** linked to a customer record. Payment profiles are used for one-time payments, autopay enrollment, and recurring billing.

Each payment profile is associated with exactly one customer and one payment gateway. Credit card profiles store tokenized references (never raw card numbers), while ACH profiles store bank account and routing numbers that are vaulted through the configured gateway. The API supports multiple gateways including **Braintree**, **Element**, **NMI**, **Authorize.net**, and **Payrix**.

Common use-cases include:

- Adding a new credit card payment profile from a tokenized card collected via Braintree, Element, or NMI hosted fields.
- Enrolling a customer in autopay by creating a profile with the `autopay` flag set.
- Searching for payment profiles by customer or office to display on a customer detail page.
- Updating billing address or expiration date on an existing profile without re-tokenizing.
- Removing an expired or invalid payment method from a customer account.

**Tip**
    Payment profiles never store raw credit card numbers. For credit card profiles, you must first tokenize the card through your payment gateway (Braintree, Element, NMI, Payrix, or Authorize.net CIM) and then pass the resulting `merchantID` and/or `merchantToken` to this API.
  **Gateway-Specific Token Requirements**
    The required token fields vary by gateway. Braintree and Authorize.net require both `merchantID` and `merchantToken`. Element requires `merchantID` only. NMI and Payrix accept either alone — at least one is required, and each token triggers a different flow. See the [Create](/apidocs/payment-profiles#create) section for full details.
  **Deleted Customers and Negative `officeID`**
    When a customer is deleted, FieldRoutes soft-deletes the customer and its related records by negating their `officeID` (for example, office `5` becomes `-5`). A negative `officeID` therefore indicates the record belongs to a deleted customer; such records are excluded from normal office-scoped queries.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/paymentProfile/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/paymentProfile/search HTTP/1.1
Host: mycompany.fieldroutes.com
Content-Type: application/json

{
  "authenticationToken": "YOUR_AUTH_TOKEN",
  "authenticationKey": "YOUR_AUTH_KEY",
  ...
}
```

**Security Note**
    Never expose your API credentials in client-side code or public repositories. Rotate keys immediately if they are compromised. Payment profile data is PCI-sensitive; always use HTTPS and limit API key access to trusted server-side integrations.
  

## 3. Data Model

The following fields are returned in full Payment Profile records when using `includeData=1` on the search endpoint or when calling the get endpoint.

| Field | Type | Description |
| --- | --- | --- |
| `paymentProfileID` | int | Unique primary key for the payment profile. |
| `customerID` | int | Foreign key to the customer that owns this payment profile. |
| `officeID` | int | The FieldRoutes office ID of the customer that owns this profile (derived from the customer record). A negative value (e.g. `-5`) indicates the record belongs to a deleted customer. |
| `createdBy` | int | Employee ID of the user who created the payment profile. |
| `description` | string | Free-text description of the payment profile. |
| `dateCreated` | datetime | Timestamp when the payment profile was created. |
| `dateUpdated` | datetime | Timestamp of the last update to the payment profile. |
| `status` | int | Profile status: `-1` = soft deleted, `0` = empty, `1` = valid, `2` = invalid, `3` = expired, `4` = last transaction failed. |
| `statusNotes` | string | Additional notes about the current status (e.g., decline reason). |
| `billingName` | string | Full name associated with the payment method. |
| `billingAddress1` | string | Primary billing street address. |
| `billingAddress2` | string | Secondary billing address line (suite, apt, etc.). |
| `billingCity` | string | Billing city. |
| `billingState` | string | Billing state or province abbreviation. |
| `billingZip` | string | Billing postal/ZIP code. |
| `billingCountryID` | int | Billing country code (e.g., US). |
| `billingPhone` | string | Phone number associated with the billing account. |
| `billingEmail` | string | Email address associated with the billing account. |
| `paymentMethod` | int | Payment type: `1` = credit card, `2` = ACH (bank account). |
| `gateway` | string | Payment gateway identifier: `authorize`, `nmi`, `brain` (Braintree), `element`, or `payrix`. |
| Credit Card Fields (paymentMethod = 1) |
| `merchantID` | string | Gateway profile ID / token reference (maps to `profileID` internally). Semantics vary by gateway — see the [Create](/apidocs/payment-profiles#create) section's Gateway Token Requirements callout. |
| `merchantToken` | string | Gateway payment method token (maps to `paymentProfileID` internally). Semantics vary by gateway — see the [Create](/apidocs/payment-profiles#create) section's Gateway Token Requirements callout. |
| `lastFour` | string | Last four digits of the credit card number. |
| `expMonth` | string | Credit card expiration month (2-digit, e.g., `03`). |
| `expYear` | string | Credit card expiration year (2-digit, e.g., `27`). |
| `cardType` | string | Card brand: e.g., `Visa`, `Mastercard`, `Amex`, `Discover`. |
| ACH Fields (paymentMethod = 2) |
| `bankName` | string | Name of the bank institution. |
| `accountNumber` | string | Masked bank account number (e.g., `****3333`). Only the last four digits are exposed in GET responses. |
| `routingNumber` | string | Bank routing/transit number (9 digits). |
| `checkType` | int | Check type: `0` = personal, `1` = business. |
| `accountType` | int | Account type: `0` = checking, `1` = savings. |
| Meta / Payment Retry Fields |
| `failedAttempts` | int | Number of consecutive failed payment attempts on this profile. |
| `sentFailureDate` | date | Date a failure notification was sent to the customer. |
| `lastAttemptDate` | date | Date of the most recent payment attempt using this profile. |
| `paymentHoldDate` | date | Date until which payments are held/suspended on this profile. |
| `retryPoints` | int | Internal retry scoring used by the payment retry engine. |
| `initialTransactionID` | string | Gateway transaction ID from the initial profile creation/validation. |
| `lastDeclineType` | string | Category of the most recent decline (e.g., hard decline, soft decline). |

### Conditional / Optional Fields

The following field is only returned when its corresponding `include*` parameter is sent with the request:

| Field | Type | Requires Parameter | Description |
| --- | --- | --- | --- |
| `conveniencePaymentPlans` | array<object> | `includeConveniencePayment=1` | Array of convenience payment plan objects linked to this payment profile via `conveniencePaymentPlans.paymentProfileID`. Empty array when the profile has no associated plans. Available on the [Get](/apidocs/payment-profiles#get) endpoint. |

Each `conveniencePaymentPlans` entry has the following shape:

| Field | Type | Description |
| --- | --- | --- |
| `conveniencePaymentPlanID` | int | Unique primary key of the convenience payment plan. |
| `customerID` | int | Customer the plan belongs to. |
| `officeID` | int | FieldRoutes office that owns the plan. |
| `active` | int | `1` if the plan is active, `0` if inactive. |
| `title` | string | Display title of the plan. |
| `paymentProfileID` | int | Payment profile used to charge the plan. Matches the parent record's `paymentProfileID`. |
| `frequency` | int | Number of days between charges (e.g., `30` for monthly). |
| `nextChargeDate` | datetime | Date/time of the next scheduled charge. |
| `nextChargeAmount` | decimal | Amount, in dollars, that will be charged on `nextChargeDate`. |
| `endDate` | datetime | Date/time the plan ends. `null` for open-ended plans. |
| `includeInitialInvoices` | int | `1` if initial-service invoices are included in the plan, `0` otherwise. |
| `dateCreated` | datetime | Timestamp when the plan was created. |
| `dateUpdated` | datetime | Timestamp of the last update to the plan. |
| `createdBy` | int | Employee ID of the user who created the plan. |
| `updatedBy` | int | Employee ID of the user who last updated the plan. |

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
  "endpoint": "paymentProfile",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```

Business-logic rejections (e.g., gateway failures) may return HTTP `200` with `success: false` and a `message` field. Always check the `success` flag, not only the HTTP status.

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access the payment profiles endpoint. |
| `400` | A required parameter is missing or has an invalid value (e.g., non-numeric ID, invalid payment method). |
| `404` | No payment profile found for the supplied `paymentProfileID`. |
| `200` + `success:false` | Business rule violation or gateway error. See the `error` or `message` field for details. |
| `500` | Internal server error — contact FieldRoutes support. |

### Common Validation Errors

| Condition | Message |
| --- | --- |
| Customer does not belong to API office | "Payment Profile {customerID} does not belong to office {officeID}." |
| CC create missing tokens | "merchantID and merchantToken required for cc" |
| ACH create missing bank details | "accountNumber and routingNumber required for ach" |
| Element token not found | "Payment profile not found on element" |
| Element connection failure | "unable to connect to element to resolve token" |
| Element import failure | "Could not import payment profile" |
| Profile does not belong to office (update/delete) | "Payment Profile {paymentProfileID} does not belong to office {officeID}." |
| Delete gateway failure | "Could not delete Payment Profile: {gateway message}" |

## 10. Full Examples

### Example 1: Search for All Valid Credit Card Profiles for a Customer

```
## Request
POST /api/paymentProfile/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerIDs": 500,
  "paymentMethod": 1,
  "status": 1,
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
  "endpoint": "paymentProfile",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "paymentProfileIDs": [101, 102],
  "propertyName": "paymentProfileIDs"
}}
```

### Example 2: Create a Braintree Credit Card Profile with Autopay

```
## Request
POST /api/paymentProfile/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerID": 500,
  "paymentMethod": 1,
  "gateway": "brain",
  "merchantID": "bt_customer_abc123",
  "merchantToken": "bt_pm_token_xyz789",
  "lastFour": 4242,
  "billingName": "Jane Smith",
  "billingAddress1": "123 Main St",
  "billingCity": "Dallas",
  "billingState": "TX",
  "billingZip": 75201,
  "billingCountryID": "US",
  "autopay": 1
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
  "endpoint": "paymentProfile",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the paymentProfileID of the affected record
  "propertyName": "result"
}}
```

### Example 3: Create an ACH Profile

```
## Request
POST /api/paymentProfile/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerID": 500,
  "paymentMethod": 2,
  "gateway": "authorize",
  "bankName": "First National Bank",
  "accountNumber": 123456789,
  "routingNumber": 021000021,
  "checkType": 0,
  "accountType": 0,
  "billingName": "Jane Smith",
  "billingState": "TX",
  "billingZip": 75201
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
  "endpoint": "paymentProfile",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the paymentProfileID of the affected record
  "propertyName": "result"
}}
```

### Example 4: Create an ACH Profile via Element Token Import

```
## Request — no accountNumber/routingNumber needed; Element token is resolved remotely
POST /api/paymentProfile/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerID": 500,
  "paymentMethod": 2,
  "gateway": "element",
  "merchantID": "element_token_abc123",
  "billingName": "Jane Smith",
  "billingState": "TX",
  "billingZip": 75201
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
  "endpoint": "paymentProfile",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the paymentProfileID of the affected record
  "propertyName": "result"
}}
```

### Example 5: Update Card Expiration and Enable Autopay

```
## Request
POST /api/paymentProfile/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "paymentProfileID": 201,
  "expMonth": 06,
  "expYear": 29,
  "autopay": 1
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
  "endpoint": "paymentProfile",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the paymentProfileID of the affected record
  "propertyName": "result"
}}
```

### Example 6: Delete a Payment Profile

```
## Request
POST /api/paymentProfile/delete HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "paymentProfileID": 201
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
  "endpoint": "paymentProfile",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```
