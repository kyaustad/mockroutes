---
title: "Tickets"
slug: "tickets"
updated: 2026-10-16T22:29:49Z
published: 2026-10-16T22:29:49Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/tickets"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Tickets

FR
    FieldRoutes

# Tickets API Reference

Create, retrieve, update, and delete tickets (invoices), and manage ticket line-item add-ons.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Tickets API manages **tickets** (also known as invoices) within the FieldRoutes platform. A ticket represents a billable event for a customer — it may be generated from an appointment, created as a recurring billing charge, or produced as a standalone administrative invoice. Tickets track the service charge, tax, line-item add-ons, and outstanding balance for each billing event.

Tickets can also serve as **templates** for subscriptions: an initial ticket template (templateType `I`) or a recurring ticket template (templateType `R`) defines the pricing structure for a subscription’s first and subsequent billing cycles, respectively.

Common use-cases include:

- Searching for open invoices by customer to display outstanding balances on a customer portal.
- Creating a standalone invoice for an administrative fee or one-time charge.
- Updating a ticket template to change recurring billing amounts for a subscription.
- Managing line-item add-ons (products, discounts, extra services) on an invoice.
- Synchronizing invoice data with an external accounting system.

**Tip**
    When using `search` with `includeData=1`, each ticket record automatically includes its nested `items` array of line-item add-ons. You do not need a separate `getAddOns` call in that case.
  **Search Limit**
    The search endpoint returns a maximum of **50,000 ticket IDs** per request. When `includeData=1` is specified, full records are limited to **1,000 rows**. Use date range filters to paginate through large result sets.
  **Deleted Customers and Negative `officeID`**
    When a customer is deleted, FieldRoutes soft-deletes the customer and its related records by negating their `officeID` (for example, office `5` becomes `-5`). A negative `officeID` therefore indicates the record belongs to a deleted customer; such records are excluded from normal office-scoped queries.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/ticket/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/ticket/search HTTP/1.1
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

### 3.1 Ticket Record

The following fields are returned in full ticket records (via `getData` or `search` with `includeData=1`).

| Field | Type | Description |
| --- | --- | --- |
| `ticketID` | int | Unique primary key identifying this ticket/invoice. |
| `customerID` | int | The customer who owns this ticket. Foreign key to the `customers` table. |
| `billToAccountID` | int | The billing account responsible for payment. When a customer has a separate billing entity (e.g., a property management company), this will differ from `customerID`. `0` indicates the customer’s default billing account. |
| `officeID` | int | The FieldRoutes office that owns and manages this ticket. A negative value (e.g. `-5`) indicates the record belongs to a deleted customer. |
| `dateCreated` | datetime | Timestamp when this ticket was first created. |
| `invoiceDate` | date | The billing date assigned to this invoice. This is the date the charge is recognized in financial reporting. |
| `dateUpdated` | date | Timestamp of the most recent modification to this ticket. |
| `active` | int | Status of the ticket. `1` = active (counts toward customer balance and A/R aging), `0` = inactive/pending, `-1` = ticket template (used to define subscription pricing). **Note:** this field is named `active` in responses but `status` in search, create, and update request parameters — they refer to the same value. |
| `subTotal` | decimal | Pre-tax subtotal: the base service charge plus the sum of all line-item add-ons. |
| `taxAmount` | decimal | Total calculated tax amount based on the applicable tax rate and taxable items. |
| `total` | decimal | Grand total of the invoice: `subTotal + taxAmount`. |
| `serviceCharge` | decimal | The base service charge for this ticket before any add-on line items. |
| `serviceTaxable` | int | Whether the base service charge is subject to tax. `1` = taxable, `0` = not taxable. |
| `productionValue` | number | Value used for reporting and commission calculations. A value of `-1` is a system sentinel meaning “same as subTotal.” |
| `isCustomProduction` | int | `1` when `productionValue` was set manually (custom), `0` when it is system-derived from `subTotal`. |
| `taxRate` | decimal | The tax rate applied to this ticket, inherited from the customer’s tax configuration at the time of creation. |
| `appointmentID` | int | The appointment this ticket was generated for. `0` if the ticket is not linked to an appointment (e.g., recurring billing invoices or standalone administrative charges). |
| `balance` | decimal | Remaining unpaid balance on this ticket. A balance of `0.00` indicates the invoice is fully paid. |
| `subscriptionID` | int | Only populated when the ticket is a **template** for a subscription. Contains the subscription ID that this template defines pricing for. Active invoices will have `0`. |
| `autoGenerated` | int | The subscription ID that automatically generated this ticket as part of recurring billing, a renewal, or an initial service invoice. |
| `autoGeneratedType` | string | Indicates how the invoice was auto-generated. Values: `INITIAL` (initial invoice), `RECURRING` (recurring billing invoice), `RENEWAL` (renewal invoice). |
| `renewalID` | int | The subscription ID that generated this ticket as part of a subscription renewal process. |
| `serviceID` | int | The service type associated with this ticket. Foreign key to the `serviceTypes` table. |
| `items` | array | Nested array of line-item add-ons attached to this ticket. Each item follows the Add-On data model below. Populated when retrieved via `getData` or `search` with `includeData=1`. |
| `invoiceNumber` | string | The human-readable invoice number displayed to customers and on printed invoices. |
| `templateType` | string | Indicates whether this ticket is a template. `I` = initial ticket template, `R` = recurring ticket template, `NA` = not a template (regular invoice). |
| `glNumber` | string | General ledger account number for accounting integration and revenue classification. |
| `createdBy` | int | The employee ID of the user who created this ticket. |

### 3.2 Ticket Add-On (Line Item)

Add-ons represent individual line items on a ticket — products sold, additional services rendered, discounts applied, or miscellaneous charges. Each add-on contributes to the ticket’s subtotal.

| Field | Type | Description |
| --- | --- | --- |
| `itemID` | int | Unique primary key for this line item in the `ticketItems` table. |
| `ticketID` | int | The ticket this line item belongs to. Foreign key to `tickets`. |
| `description` | string | Customer-facing text describing the line item (e.g., “Rodent Bait Station” or “Multi-service discount”). |
| `quantity` | int | Number of units for this line item. The total charge is `quantity × amount`. |
| `amount` | number | Per-unit charge amount in USD. Negative values represent discounts or credits. |
| `productID` | int | Foreign key to the `products` table. `0` if this line item is not linked to a specific product. |
| `serviceID` | int | Foreign key to the `serviceTypes` table. Used when the add-on represents an additional service type. |
| `taxable` | int | Whether this line item is subject to tax. `1` = taxable, `0` = not taxable. Items with negative amounts (discounts) cannot be taxable. |
| `creditTo` | int | Employee ID who receives commission credit for this line item. `0` if no specific employee is credited. |
| `unitID` | int | Foreign key to the `units` table. Applicable for unit-specific add-ons on multi-unit customer accounts (e.g., apartment complexes). |

## 14. Error Handling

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
  "requestAction": "update",
  "endpoint": "ticket",
  "success": false,
  "errorCode": 1001,
  "error": "Human-readable description of the error."
}
```

Business-logic rejections (e.g., validation failures) return HTTP `200` with `success: false` and an `error` or `message` field. Always check the `success` flag, not only the HTTP status.

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value (e.g., non-numeric ID, invalid date format). |
| `404` | No ticket found for the supplied identifier. |
| `200` + `success:false` | Business rule violation — see the `error` field for details. |
| `500` | Internal server error — contact FieldRoutes support. |

### Common Validation Errors

| Condition | Error Message |
| --- | --- |
| Invoice date before monthly close | "You must choose a date after the month closed date. (MM/DD/YYYY)" |
| Invalid or missing customer | "Customer must exist!" |
| Customer not in current office | "Customer {id} does not belong to office {officeID}." |
| Negative service charge | "ServiceCharge must be positive." |
| Service type not in current office | "Service {id} does not belong to office {officeID}." |
| Billing account not in current office | "Customer {id} does not belong to office {officeID}." |
| Subscription not in current office | "Subscription {id} does not belong to office {officeID}." |
| Ticket not in current office | "Ticket {id} does not belong to office {officeID}." |
| Ticket not found on update | "Fatal Error: Could not load ticket." |
| Invalid addons parameter | "Must send addons array" |
| Negative ticketID / serviceID / subscriptionID | "{fieldName} must be positive." |

## 15. Full Examples

### Example 1: Search for Unpaid Invoices by Customer

```
## Request
POST /api/ticket/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "status": 1,
  "includeData": 1,
  "customerIDs": [200]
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
  "endpoint": "ticket",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "ticketIDs": [101, 102],
  "propertyName": "ticketIDs"
}}
```

### Example 2: Create a Standalone Invoice with Add-Ons

```
## Request
POST /api/ticket/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerID": 200,
  "serviceID": 5,
  "date": "2026-04-15",
  "serviceCharge": 75.00,
  "subscriptionID": 0,
  "additionalNotes": "Quarterly pest treatment",
  "addons[0][description]": "Rodent Bait Station",
  "addons[0][amount]": 20.00,
  "addons[0][quantity]": 1,
  "addons[0][taxable]": 1,
  "addons[0][productID]": 12,
  "addons[1][description]": "Multi-service discount",
  "addons[1][amount]": -10.00,
  "addons[1][quantity]": 1,
  "addons[1][taxable]": 0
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
  "endpoint": "ticket",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the ticketID of the affected record
  "propertyName": "result"
}}
```

### Example 3: Update a Ticket’s Service Charge

```
## Request
POST /api/ticket/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "ticketID": 5001,
  "serviceCharge": 85.00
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
  "endpoint": "ticket",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the ticketID of the affected record
  "propertyName": "result"
}}
```

### Example 4: Add a Line Item to an Existing Ticket

```
## Request
POST /api/ticket/createAddOn HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "ticketID": 5001,
  "description": "Termite Monitoring Station",
  "amount": 35.00,
  "quantity": 2,
  "taxable": 1,
  "productID": 15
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
  "requestAction": "createAddOn",
  "endpoint": "ticket",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the ticketID of the affected record
  "propertyName": "result"
}}
```

### Example 5: Replace All Add-Ons on a Ticket

```
## Request
POST /api/ticket/setAddOns HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "ticketID": 5001,
  "addons[0][description]": "Updated Bait Station",
  "addons[0][amount]": 25.00,
  "addons[0][quantity]": 1,
  "addons[0][taxable]": 1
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
  "requestAction": "setAddOns",
  "endpoint": "ticket",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the ticketID of the affected record
  "propertyName": "result"
}}
```

### Example 6: Delete a Ticket

```
## Request
POST /api/ticket/delete HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "ticketID": 5003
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
  "endpoint": "ticket",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```
