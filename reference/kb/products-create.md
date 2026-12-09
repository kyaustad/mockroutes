---
title: "Create"
slug: "products-create"
updated: 2026-10-16T22:30:08Z
published: 2026-10-16T22:30:08Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/products-create"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create

## 6. Create

POST
    /api/product/create

Creates a new add-on product. The product is immediately available in the office's add-on selection lists (subject to visibility settings). Returns the newly created `productID`.

**Office Validation**
    The `officeID` parameter must either match the office associated with your API credentials or be set to `-1` (global). Any other value will be rejected with an authorization error.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `description` | string | Yes | Human-readable name or description of the product. |
| `amount` | number | Yes | Unit price of the product (e.g. `12.50`). |
| `taxable` | int | Yes | Whether the product is subject to sales tax. `1` = taxable, `0` = tax-exempt. |
| `code` | string | Yes | Product code for identification in reports and invoices. Maximum 25 characters. |
| `category` | string | Yes | Product category for grouping (e.g. "Chemicals", "Equipment"). |
| `visible` | int | Yes | Whether the product appears in back-office add-on lists. `1` = visible, `0` = hidden. |
| `salesVisible` | int | Yes | Whether the product is visible to sales reps on the mobile app. `1` = visible, `0` = hidden. |
| `recurring` | int | Yes | Recurring behavior. `0` = appears only on the service ticket where it was added. `1` = appears on every service ticket for the subscription. |
| `officeID` | int | No | Office that owns the product. Defaults to the office associated with your API credentials. Pass `-1` to make the product available to all offices. **Must match your API key's office or be `-1`.** |

### Business Rules

- If `officeID` is omitted, it defaults to the office associated with the authenticated API key.
- If `officeID` is supplied, it must either match the authenticated office or be `-1`. Any other value raises an authorization exception: *"officeID does not match the authorization key!"*
- The product is validated on save and may be rejected if a field value is invalid.

### Response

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
  "endpoint": "product",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the productID of the affected record
  "propertyName": "result"
}}
```
