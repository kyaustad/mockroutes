---
title: "Search / List"
slug: "compass-customers-search-list"
updated: 2026-10-16T22:29:59Z
published: 2026-10-16T22:29:59Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/compass-customers-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/compassCustomer/search

Returns a list of customer IDs (and optionally full records) for customers attributed via the Compass marketing platform. Results are gathered from all service centers associated with the specified offices.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `officeIDs` | int\|array | No | Filter by office ID(s). Defaults to offices associated with your API key. |
| `customerIDs` | int\|array | No | Filter by specific customer ID(s). |
| `dateAdded` | date | No | Filter by customer creation date. Supports operators: `=`, `!=`, `&gt;=`, `&lt;=`, `&gt;`, `&lt;`, `BETWEEN`, `IN`. |
| `includeData` | bool | No | If `1`, return full records in addition to IDs. **Limited to 1,000 rows per request**. |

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
  "endpoint": "compassCustomer",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "compassCustomerIDs": [101, 102],
  "propertyName": "compassCustomerIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "compassCustomerIDsNoDataExported": [],
  "compassCustomers": [
    {
      "customerID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "compassCustomers"
}
```
