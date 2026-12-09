---
title: "Products"
slug: "products"
updated: 2026-10-16T22:29:31Z
published: 2026-10-16T22:29:31Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/products"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Products

FR
    FieldRoutes

# Products API Reference

Create, retrieve, and update add-on products (chemicals, materials, equipment) attached to service tickets.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Products API manages **add-on products** within FieldRoutes — line-item materials, chemicals, equipment, or other billable items that can be attached to service tickets. Products are office-scoped (or globally available with `officeID = -1`) and appear as selectable add-ons when technicians complete a service or when back-office staff configure recurring service plans.

Each product carries its own unit price, tax status, product code, and visibility settings that control where and when it appears in the FieldRoutes UI and the mobile app.

Common use-cases include:

- Synchronizing your product catalog from an external ERP or inventory system into FieldRoutes.
- Searching for products by category or code to build custom pricing or reporting dashboards.
- Creating new add-on products when new chemicals or materials are introduced to your service lineup.
- Toggling product visibility to hide discontinued items from technician mobile apps without deleting historical data.

**Tip**
    Products with `officeID = -1` are available to all offices. When retrieving product data, global products are automatically included alongside office-specific products.
  **Delete Not Available**
    The delete endpoint is intentionally disabled for products. To remove a product from active use, set `visible` and `salesVisible` to `0` via the update endpoint. This preserves historical records on completed service tickets.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/product/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/product/search HTTP/1.1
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

The following fields are returned in full Product records when using `includeData=1` on search or via the getData endpoint.

| Field | Type | Description |
| --- | --- | --- |
| `productID` | int | Unique primary key identifying the product. |
| `officeID` | int | The FieldRoutes office that owns this product. A value of `-1` indicates the product is globally available to all offices. |
| `description` | string | Human-readable name or description of the product (e.g. "Termite Bait Station", "Rodent Trap - Large"). |
| `glAccountID` | string | General ledger account ID associated with this product for accounting and revenue reporting purposes. |
| `amount` | number | Unit cost of the product in the office's default currency (e.g. `12.50`). This is the price charged to the customer per unit when the product is added to a service ticket. |
| `taxable` | int | Whether sales tax applies to this product. `1` = taxable, `0` = tax-exempt. |
| `code` | string | Short product code used for identification in reports and invoices (up to 10 characters in data records). |
| `category` | string | Product category for grouping and filtering (e.g. "Chemicals", "Equipment", "Bait Stations"). |
| `visible` | int | Controls visibility in the back-office add-on selection lists. `1` = visible, `0` = hidden. Hidden products can still appear on historical tickets. |
| `salesVisible` | int | Controls visibility for sales representatives on the FieldRoutes mobile app. `1` = visible, `0` = hidden. |
| `recurring` | int | Determines recurring behavior. `0` = the product appears only on the specific service ticket it was added to. `1` = the product automatically appears on every service ticket for the subscription. |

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
  "requestAction": "update",
  "endpoint": "product",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the productID of the affected record
  "propertyName": "result"
}}
```

Business-logic rejections (e.g. validation failures) may return HTTP `200` with `success: false`. Always check the `success` flag, not only the HTTP status.

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access the products endpoint. |
| `400` | A required parameter is missing or has an invalid value (e.g. non-numeric ID, missing `description`). |
| `404` | No product found for the supplied `productID`. |
| `200` + `success:false` | Business rule violation. See the `error` or `message` field for details. |
| `500` | Internal server error — contact FieldRoutes support. |

### Common Validation Errors

| Condition | Message |
| --- | --- |
| Office mismatch on create | "officeID does not match the authorization key!" |
| Ownership check failure on update | "productID not owned by the key associated with this office" |
| Missing required parameter | "Missing required parameter: <parameterName>" |
| Invalid parameter type | "Invalid value for parameter: <parameterName>" |

## 9. Full Examples

### Example 1: Search for All Visible Products

```
## Request
POST /api/product/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "visible": 1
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
  "endpoint": "product",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "productIDs": [101, 102],
  "propertyName": "productIDs"
}}
```

### Example 2: Search by Category with Full Data

```
## Request
POST /api/product/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "category": "Chemicals",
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
  "endpoint": "product",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "productIDs": [101, 102],
  "propertyName": "productIDs"
}}
```

### Example 3: Get Full Product Details

```
## Request
POST /api/product/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "productID": 101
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
  "endpoint": "product",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "products": [
    {
      "productID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "products"
}}
```

### Example 4: Create a New Product

```
## Request
POST /api/product/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "description": "Rodent Bait Box - Medium",
  "amount": 22.50,
  "taxable": 1,
  "code": "RBB-MED",
  "category": "Equipment",
  "visible": 1,
  "salesVisible": 1,
  "recurring": 0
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
  "endpoint": "product",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the productID of the affected record
  "propertyName": "result"
}}
```

### Example 5: Update a Product (Change Price and Hide from Sales)

```
## Request
POST /api/product/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "productID": 101,
  "amount": 49.99,
  "salesVisible": 0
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
  "endpoint": "product",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the productID of the affected record
  "propertyName": "result"
}}
```

### Example 6: Soft-Delete a Discontinued Product

```
## Request — hide from all selection lists while preserving history
POST /api/product/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "productID": 105,
  "visible": 0,
  "salesVisible": 0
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
  "endpoint": "product",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the productID of the affected record
  "propertyName": "result"
}}
```

### Example 7: Create a Global Product (All Offices)

```
## Request — officeID=-1 makes the product available to every office
POST /api/product/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "description": "Universal Glue Board",
  "amount": 3.25,
  "taxable": 0,
  "code": "UGB-001",
  "category": "Traps",
  "visible": 1,
  "salesVisible": 1,
  "recurring": 0,
  "officeID": -1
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
  "endpoint": "product",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the productID of the affected record
  "propertyName": "result"
}}
```
