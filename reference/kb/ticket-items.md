---
title: "Ticket Items"
slug: "ticket-items"
updated: 2026-10-16T22:29:48Z
published: 2026-10-16T22:29:48Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/ticket-items"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Ticket Items

FR
    FieldRoutes

# Ticket Items API Reference

Retrieve individual line items from service tickets including charges, products, and add-ons.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Ticket Items API provides read-only access to individual **line items** on service tickets (invoices). Each ticket item represents a charge, product, or service rendered as part of an appointment. Items are linked to tickets, products, and service types, enabling detailed financial and operational reporting.

Common use-cases include:

- Extracting line-item detail from invoices for integration with an external accounting system.
- Reporting on product usage and revenue by service type across offices.
- Building custom dashboards that show per-item breakdowns of completed services.

**Tip**
    This is a read-only endpoint. Ticket items are created automatically when appointments are completed or when charges are added to tickets in the FieldRoutes application.
  **Deleted Customers and Negative `officeID`**
    When a customer is deleted, FieldRoutes soft-deletes the customer and its related records by negating their `officeID` (for example, office `5` becomes `-5`). A negative `officeID` therefore indicates the record belongs to a deleted customer; such records are excluded from normal office-scoped queries.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/ticketItem/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/ticketItem/search HTTP/1.1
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

The following fields are returned in full Ticket Item records.

| Field | Type | Description |
| --- | --- | --- |
| `itemID` | int | Unique primary key of the ticket item. |
| `ticketID` | int | Foreign key to the parent ticket (invoice). |
| `officeID` | int | The FieldRoutes office that owns the parent ticket. A negative value (e.g. `-5`) indicates the record belongs to a deleted customer. |
| `description` | string | Line item description text. |
| `quantity` | int | Quantity of units for this line item. |
| `amount` | decimal | Dollar amount for this line item. |
| `productID` | int | Foreign key to the product record. `0` if not a product-based item. |
| `serviceID` | int | Foreign key to the service type. |
| `taxable` | int | Whether this item is taxable. `1` = taxable, `0` = not taxable. |
| `creditTo` | int | Employee ID credited for this line item (used in commission calculations). |
| `unitID` | int | Unit of measure identifier. |
| `glNumber` | string | General ledger account number for accounting integration. |
| `measurementSF` | int | Square footage measurement associated with this item. |
| `measurementLF` | int | Linear footage measurement associated with this item. |
| `prepaymentAmount` | int | Amount applied from prepayment credit. |
| `category` | string | Product category (from the linked product record). |
| `code` | string | Product code (from the linked product record). |
| `dateCreated` | datetime | Timestamp when this ticket item was created. |
| `dateUpdated` | datetime | Timestamp of the last update to this ticket item. |

## 6. Error Handling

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
  "requestAction": "get",
  "endpoint": "ticketItem",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "ticketItemIDs": [101, 102],
  "propertyName": "ticketItemIDs"
}}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "ticketItemIDsNoDataExported": [],
  "ticketItems": [
    {
      "itemID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "ticketItems"
}}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value. |
| `404` | Ticket item not found for the supplied identifier. |
| `500` | Internal server error -- contact FieldRoutes support. |

## 7. Full Examples

### Example 1: Get all line items for a specific ticket

```
## Request
POST /api/ticketItem/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "ticketID": 200,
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
  "endpoint": "ticketItem",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "ticketItemIDs": [101, 102],
  "propertyName": "ticketItemIDs"
}}
```

### Example 2: Search ticket items by product and date range

```
## Request
POST /api/ticketItem/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "productID": 15,
  "dateCreated": "2025-03-01"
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
  "endpoint": "ticketItem",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "ticketItemIDs": [101, 102],
  "propertyName": "ticketItemIDs"
}}
```

### Example 3: Get a single ticket item by ID

```
## Request
POST /api/ticketItem/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "itemID": 501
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
  "endpoint": "ticketItem",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "ticketItems": [
    {
      "itemID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "ticketItems"
}}
```
