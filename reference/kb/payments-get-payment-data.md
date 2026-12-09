---
title: "Get Payment Data"
slug: "payments-get-payment-data"
updated: 2026-10-16T22:30:08Z
published: 2026-10-16T22:30:08Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/payments-get-payment-data"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get Payment Data

## 5. Get Payment Data

POST
    /api/payment/get

Retrieves full payment records by one or more payment IDs. Returns all fields described in the Data Model section, including the structured `paymentApplications` array showing how each payment was distributed across invoices.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `paymentIDs` | int \| int[] | Yes | One or more payment IDs to retrieve. Pass as a single value or an array. |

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
  "endpoint": "payment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "payments": [
    {
      "paymentID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "payments"
}}
```
