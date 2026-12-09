---
title: "Get (getData)"
slug: "customer-flag-get-getdata"
updated: 2026-10-16T22:30:01Z
published: 2026-10-16T22:30:01Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/customer-flag-get-getdata"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get (getData)

## 5. Get (getData)

POST
    /api/customerFlag/get

Retrieves all flag records for a set of customer IDs. Returns multiple rows per customer (one per active flag). This endpoint supports an additional filter to limit which flags are returned.

**Note**
    This function has an additional standard filter for `limitCustomerFlags` that helps suppress unnecessary flags from the result set.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `customerIDs` | array<int> | Yes | Array of customer IDs to retrieve flags for. |
| `limitCustomerFlags` | object | No | Standard search filter to limit which flags are returned. Uses the operator/value format: `{"operator": "IN", "value": ["myFlag", "paidInFull"]}` |
| `dataLink` | bool | No | If `1`, merges linked data from the originating endpoint into the response. |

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
  "endpoint": "customerFlag",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the customerID of the affected record
  "propertyName": "result"
}}
```

**Default Limit**
    By default, `getData` returns a maximum of 1,000 rows. Refine your `customerIDs` or `limitCustomerFlags` filters to keep results within this limit.
