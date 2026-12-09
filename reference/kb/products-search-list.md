---
title: "Search / List"
slug: "products-search-list"
updated: 2026-10-16T22:30:08Z
published: 2026-10-16T22:30:08Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/products-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/product/search

Returns a list of product IDs (and optionally full records) matching the supplied filters. All filters are combined with AND logic. Results are ordered by `productID` ascending and limited to 50,000 rows.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `productID` | int | No | Filter by a specific product's primary key. Accepts a single ID or an array of IDs. |
| `officeIDs` | int | No | Filter by office. Pass `-1` to retrieve only globally available products. Accepts a single ID or an array of IDs. |
| `code` | string | No | Filter by product code (up to 25 characters). Exact match. |
| `category` | string | No | Filter by product category. Exact match. |
| `visible` | int | No | Filter by back-office visibility status. `1` = visible only, `0` = hidden only. |
| `salesVisible` | int | No | Filter by mobile app visibility for sales reps. `1` = visible only, `0` = hidden only. |
| `description` | string | No | Filter by product description. Exact match. |
| `includeData` | int | No | If `1`, return full product records in addition to IDs. **Limited to 1,000 rows per request when data is included.** |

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
  "requestAction": "search",
  "endpoint": "product",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "productIDs": [101, 102],
  "propertyName": "productIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "productIDsNoDataExported": [],
  "products": [
    {
      "productID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "products"
}
```
