---
title: "Notes"
slug: "notes"
updated: 2026-10-16T22:29:24Z
published: 2026-10-16T22:29:24Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/notes"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Notes

FR
    FieldRoutes

# Notes API Reference

Create, retrieve, update, and delete customer notes, contact logs, and communication records.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Notes API manages **customer contact notes** (internally stored in the `customerContacts` table). Notes are the primary mechanism for recording interactions, communications, cancellation reasons, and internal observations associated with a customer account. Each note is categorized by a configurable **note type** (contact type) and can optionally be linked to a subscription via a reference ID.

Notes also power email tracking: when a note represents an outbound email, the system tracks open counts, click counts, and delivery status automatically.

Common use-cases include:

- Logging a phone call, email, or in-person interaction with a customer.
- Recording a cancellation reason when a subscription is cancelled, linking it to the subscription via `referenceID`.
- Displaying technician-facing notes on the mobile app by setting `showTech = 1`.
- Surfacing customer-visible notes on invoices or the customer portal by setting `showCustomer = 1`.
- Searching notes by date range or employee to audit customer communication history.

**Tip**
    The primary key for notes is `noteID` (mapped from the internal `contactID` column). When referencing a note in other API calls, always use the `noteID` value returned by search or getData.
  **Deleted Customers and Negative `officeID`**
    When a customer is deleted, FieldRoutes soft-deletes the customer and its related records by negating their `officeID` (for example, office `5` becomes `-5`). A negative `officeID` therefore indicates the record belongs to a deleted customer; such records are excluded from normal office-scoped queries.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/note/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/note/search HTTP/1.1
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

The following fields are returned in full Note records when using the `getData` endpoint or `includeData=1` on search. Data is sourced from the `customerContacts` table joined with customers, employees, contact types, cancellation reasons, and additional contacts.

| Field | Type | Description |
| --- | --- | --- |
| `noteID` | int | Unique identifier for the note (primary key, mapped from internal `contactID`). |
| `officeIDs` | int | The FieldRoutes office that owns the customer record associated with this note. A negative value (e.g. `-5`) indicates the record belongs to a deleted customer. |
| `customerID` | int | Foreign key to the customer this note belongs to. |
| `customerName` | string | Full name of the customer (first name + last name), computed at query time. |
| `customerSpouse` | string | Comma-separated names of additional contacts (spouse/co-applicant) on the customer account. |
| `companyName` | string | Company name on the customer record, if applicable. |
| `employeeID` | int | ID of the employee who created or is associated with this note. |
| `employeeName` | string | Full name of the employee who created the note, computed at query time. |
| `date` | date | The date assigned to this note (mutable; may differ from the creation date). |
| `showCustomer` | int | `1` if the note is visible to the customer on invoices or the customer portal; `0` otherwise. |
| `showTech` | int | `1` if the note is displayed to technicians in the mobile app; `0` otherwise. |
| `cancellationReasonID` | int | Foreign key to the cancellation reason, if this note is associated with a cancellation. `0` if not applicable. |
| `cancellationReason` | string | Human-readable description of the cancellation reason, if applicable. |
| `typeID` | int | Foreign key to the `contactTypes` table. Identifies the note type (e.g., Phone Call, Email, Walk-In). |
| `type` | int | The contact type value from the `contactTypes` table describing the note type. |
| `contactTypeCategories` | string | Comma-separated list of categories associated with this note's contact type. |
| `notes` | string | The actual note content / comment body. |
| `referenceID` | int | Subscription ID this note relates to. Used for cancellation notes, reinstatement notes, and other subscription-linked events. `0` if not linked. |
| `dateAdded` | datetime | Timestamp when the note record was created in the system. |
| `dateUpdated` | datetime | Timestamp of the last modification to this note record. |
| `openCount` | int | Number of times the associated email has been opened by the customer (email notes only). |
| `clicksCount` | int | Number of times links in the associated email have been clicked by the customer (email notes only). |
| `emailStatus` | string | Delivery status of the associated email (e.g., `Processing`, `Delivered`, `Bounced`). Empty for non-email notes. |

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
  "endpoint": "note",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```

Business-logic rejections (e.g., validation failures) may return HTTP `200` with `success: false` and a `message` field. Always check the `success` flag, not only the HTTP status code.

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value (e.g., non-numeric ID, invalid date format, missing `customerID`). |
| `404` | No note found for the supplied `contactID`, or the note does not belong to the specified customer. |
| `200` + `success:false` | Business rule violation. See the `message` or `error` field for details. |
| `500` | Internal server error -- contact FieldRoutes support. |

### Common Validation Errors

| Condition | Message |
| --- | --- |
| Missing `customerID` on create | "customerID is a required parameter." |
| Missing `contactType` on create | "contactType is a required parameter." |
| Missing `notes` on create | "notes is a required parameter." |
| Invalid `contactType` value | "Invalid contactType. Please verify the note type ID exists in Admin > Preferences > Note Types." |
| Missing `contactID` on update | "contactID is a required parameter." |
| Missing required fields on update | "customerID is a required parameter." / "date is a required parameter." / "contactType is a required parameter." / "showOnInvoice is a required parameter." |
| Note not found on delete | "Record not found for the supplied identifier." |

## 10. Full Examples

### Example 1: Search Notes for a Customer

```
## Request
POST /api/note/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerIDs": 500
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
  "endpoint": "note",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "noteIDs": [101, 102],
  "propertyName": "noteIDs"
}}
```

### Example 2: Search with Date Filter and Full Data

```
## Request
POST /api/note/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerIDs": 500,
  "dateUpdated": "2026-04-01",
  "includeData": 1
}
```

### Example 3: Get Full Note Details

```
## Request
POST /api/note/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "noteID": 101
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
  "endpoint": "note",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "noteIDs": [101, 102],
  "propertyName": "noteIDs"
}}
```

### Example 4: Create a New Note

```
## Request
POST /api/note/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerID": 500,
  "date": "2026-04-06 10:00:00",
  "contactType": 3,
  "notes": "Follow-up call regarding quarterly pest treatment.",
  "employeeID": 25,
  "showTech": 1,
  "showCustomer": 0,
  "showOnInvoice": 0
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
  "endpoint": "note",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the noteID of the affected record
  "propertyName": "result"
}}
```

### Example 5: Create a Cancellation Note Linked to a Subscription

```
## Request
POST /api/note/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerID": 500,
  "date": "2026-04-06 14:30:00",
  "contactType": 5,
  "notes": "Customer requested cancellation due to relocation.",
  "cancellationReason": 12,
  "referenceID": 3001,
  "employeeID": 25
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
  "endpoint": "note",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the noteID of the affected record
  "propertyName": "result"
}}
```

### Example 6: Update an Existing Note

```
## Request
POST /api/note/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "contactID": 201,
  "customerID": 500,
  "date": "2026-04-06 10:00:00",
  "contactType": 3,
  "showOnInvoice": 0,
  "notes": "Follow-up call regarding quarterly pest treatment. Customer confirmed appointment.",
  "showTech": 1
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
  "endpoint": "note",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the noteID of the affected record
  "propertyName": "result"
}}
```

### Example 7: Delete a Note

```
## Request
POST /api/note/delete HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerID": 500,
  "contactID": 201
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
  "endpoint": "note",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```
