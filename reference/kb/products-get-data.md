---
title: "Get Data"
slug: "products-get-data"
updated: 2026-10-16T22:30:08Z
published: 2026-10-16T22:30:08Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/products-get-data"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get Data

## 5. Get Data

POST
    /api/product/get

Retrieves full product records for one or more product IDs. This is equivalent to calling search with `includeData=1`, but accepts a pre-determined set of IDs directly. Only products belonging to the authenticated office (or with `officeID = -1`) are returned.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `productID` | int | Yes | The product ID (or array of product IDs) to retrieve. Must reference products owned by the authenticated office or globally available products. |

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
  "requestAction": "get",
  "endpoint": "product",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "products": [
    {
      "productID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "products"
}}
```
