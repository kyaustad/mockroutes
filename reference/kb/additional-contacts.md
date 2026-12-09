---
title: "Additional Contacts"
slug: "additional-contacts"
updated: 2026-10-16T22:28:37Z
published: 2026-10-16T22:28:37Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/additional-contacts"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Additional Contacts

FR
    FieldRoutes

# Additional Contacts API Reference

Search, retrieve, and create additional contacts associated with customers in FieldRoutes.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Additional Contacts API manages secondary contact records associated with customers. Each additional contact belongs to a single customer and carries its own name, address, phone numbers, email, and notification preferences. Contacts can serve different roles such as billing, service, business, or WDO (Wood Destroying Organism) termite report contacts.

Common use-cases include:

- Adding a billing contact or property manager as an additional contact on a customer account.
- Retrieving all contacts for a customer to display on a customer detail page or CRM integration.
- Creating WDO/termite report contacts tied to a specific termite inspection report.
- Syncing additional contact data with an external system by polling on `dateUpdated`.

**Tip**
    Additional contact types are configurable per account under **Admin > Preferences > Customer Preferences > Additional Contact Types**. The `additionalContactTypeID` field references these configured types.
  **Read-Only Fields**
    Several fields returned in the data model (such as `editedBy`, `dateUpdated`, and `dateCreated`) are set automatically by the system and cannot be passed during create operations.
  **Deleted Customers and Negative `officeID`**
    When a customer is deleted, FieldRoutes soft-deletes the customer and its related records by negating their `officeID` (for example, office `5` becomes `-5`). A negative `officeID` therefore indicates the record belongs to a deleted customer; such records are excluded from normal office-scoped queries.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/additionalContact/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/additionalContact/search HTTP/1.1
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

The following fields are returned in full Additional Contact records when using `includeData=1` on a search or when calling the get endpoint.

| Field | Type | Description |
| --- | --- | --- |
| `additionalContactID` | int | Primary key. Unique identifier for the additional contact. |
| `additionalContactTypeID` | int | Foreign key referencing the contact type configured under Admin > Preferences > Customer Preferences > Additional Contact Types. |
| `customerID` | int | The customer ID that this additional contact belongs to. |
| `fname` | string | Contact first name. |
| `lname` | string | Contact last name. |
| `companyName` | string | Company or business name associated with this contact. |
| `address` | string | Street address. |
| `city` | string | City. |
| `state` | string | Two-letter state code (e.g. `TX`, `FL`). |
| `zip` | string | Zip / postal code. |
| `phone` | string | Primary phone number. Stored as digits only (leading 1 and non-numeric characters are stripped on create). |
| `phoneExt` | string | Extension for the primary phone number. |
| `phone2` | string | Secondary phone number. Stored as digits only. |
| `phone2Ext` | string | Extension for the secondary phone number. |
| `email` | string | Email address. |
| `smsReminders` | int | `1` if the contact has opted in for SMS reminders, `0` otherwise. |
| `phoneReminders` | int | `1` if the contact has opted in for phone call reminders, `0` otherwise. |
| `emailReminders` | int | `1` if the contact has opted in for email reminders, `0` otherwise. |
| `contactType` | enum | Role of this contact. Valid values: `BILLING`, `BUSINESS`, `SERVICE`, `SERVICE_BILLING`, `TERMITE`. |
| `businessContactID` | int | Reference to a business contact record, if applicable. |
| `visibility` | int | Visibility flag for the contact record. |
| `termiteReportID` | int | If this contact is tied to a WDO termite report, this will be non-null. Otherwise `0` or `null`. |
| `wdoOrderedBy` | int | `1` if this WDO contact ordered the report, `0` otherwise. |
| `wdoPartyOfInterest` | int | `1` if the WDO contact is a party of interest, `0` otherwise. |
| `wdoReportSentTo` | int | `1` if the WDO report was sent to this contact, `0` otherwise. |
| `wdoEmailOnly` | int | `1` if WDO reports should be sent via email only, `0` otherwise. |
| `description` | string | Description of the additional contact type (sourced from the `additionalContactTypes` table). |
| `addedBy` | int | Employee ID of the user who created this contact. Defaults to the authenticated employee if not specified. |
| `editedBy` | int | Employee ID of the user who last edited this contact. |
| `dateCreated` | datetime | Timestamp when the contact was created (`YYYY-MM-DD HH:MM:SS`). |
| `dateUpdated` | datetime | Timestamp of the last update (`YYYY-MM-DD HH:MM:SS`). |

## 8. Error Handling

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
  "requestAction": "create",
  "endpoint": "additionalContact",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the additionalContactID of the affected record
  "propertyName": "result"
}}
```

Business-logic rejections (e.g. validation failures) return HTTP `200` with `success: false` and a `message` field instead of `error`. Always check the `success` flag, not only the HTTP status.

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value (e.g. non-numeric ID, missing `customerID` or `additionalContactTypeID`). |
| `404` | No additional contact found for the supplied identifier. |
| `200` + `success:false` | Business rule violation. See the `message` or `error` field for details. |
| `500` | Internal server error — contact FieldRoutes support. |

### Common Validation Errors

| Condition | Message |
| --- | --- |
| Customer does not belong to office | "Customer {customerID} does not belong to office {officeID}." |
| Missing required `customerID` | "customerID is required." |
| Missing required `additionalContactTypeID` | "additionalContactTypeID is required." |
| Unable to insert record | "Unable to create additionalContact" |

## 9. Full Examples

### Example 1: Search Contacts for a Customer

```
## Request
POST /api/additionalContact/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerID": 500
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
  "endpoint": "additionalContact",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "additionalContactIDs": [101, 102],
  "propertyName": "additionalContactIDs"
}}
```

### Example 2: Search with Full Data

```
## Request
POST /api/additionalContact/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerID": 500,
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
  "endpoint": "additionalContact",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "additionalContactIDs": [101, 102],
  "propertyName": "additionalContactIDs"
}}
```

### Example 3: Get a Single Contact

```
## Request
POST /api/additionalContact/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "additionalContactID": 101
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
  "endpoint": "additionalContact",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "additionalContacts": [
    {
      "additionalContactID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "additionalContacts"
}}
```

### Example 4: Create a Billing Contact

```
## Request
POST /api/additionalContact/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerID": 500,
  "additionalContactTypeID": 3,
  "fname": "Jane",
  "lname": "Smith",
  "companyName": "Acme Property Mgmt",
  "address": "456 Oak Ave",
  "city": "Dallas",
  "state": "TX",
  "zip": 75201,
  "phone": "(214) 555-1234",
  "email": "jane.smith@acme.com",
  "contactType": "BILLING",
  "smsReminders": 1,
  "emailReminders": 1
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
  "endpoint": "additionalContact",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the additionalContactID of the affected record
  "propertyName": "result"
}}
```

### Example 5: Update a Contact's Phone and Email

```
## Request
POST /api/additionalContact/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "additionalContactID": 101,
  "phone": "(214) 555-9876",
  "email": "jane.smith@newdomain.com"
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
  "endpoint": "additionalContact",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the additionalContactID of the affected record
  "propertyName": "result"
}}
```

### Example 6: Create a WDO Termite Report Contact

```
## Request
POST /api/additionalContact/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerID": 500,
  "additionalContactTypeID": 8,
  "fname": "Real Estate",
  "lname": "Agent",
  "phone": 9725559999,
  "email": "agent@realty.com",
  "contactType": "TERMITE"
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
  "endpoint": "additionalContact",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the additionalContactID of the affected record
  "propertyName": "result"
}}
```

### Example 7: Incremental Sync Using dateUpdated

```
## Request — fetch contacts updated since last sync
POST /api/additionalContact/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "dateUpdated": "2026-04-01",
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
  "endpoint": "additionalContact",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "additionalContactIDs": [101, 102],
  "propertyName": "additionalContactIDs"
}}
```
