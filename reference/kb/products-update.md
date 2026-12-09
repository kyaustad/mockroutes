---
title: "Update"
slug: "products-update"
updated: 2026-10-16T22:30:08Z
published: 2026-10-16T22:30:08Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/products-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 7. Update

POST
    /api/product/update

Modifies an existing product. Pass only the fields you wish to change along with the required `productID`. Unchanged fields retain their current values.

**Ownership Check**
    The product identified by `productID` must belong to an office associated with your API credentials. Attempting to update a product owned by a different office will return: *"productID not owned by the key associated with this office"*.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `productID` | int | Yes | Primary key of the product to update. |
| `description` | string | No | Updated product description. |
| `amount` | number | No | Updated unit price. |
| `taxable` | int | No | Updated tax status. `1` = taxable, `0` = tax-exempt. |
| `code` | string | No | Updated product code (up to 25 characters). |
| `category` | string | No | Updated product category. |
| `visible` | int | No | Updated back-office visibility. `1` = visible, `0` = hidden. |
| `salesVisible` | int | No | Updated mobile app visibility. `1` = visible, `0` = hidden. |
| `recurring` | int | No | Updated recurring behavior. `0` = single service only, `1` = every service. |
| `officeID` | int | No | Updated owning office. Must match the authenticated office or be `-1`. |

### Business Rules

- The product must be owned by one of the offices associated with the API key. Ownership is verified via the `products` table before any update is applied.
- Only the supplied parameters are changed; all other fields on the product keep their current values.
- To effectively "delete" a product without losing historical data, set both `visible` and `salesVisible` to `0`.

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
  "requestAction": "update",
  "endpoint": "product",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```
