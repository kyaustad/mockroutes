---
title: "Get Data"
slug: "reviews-get-data"
updated: 2026-10-16T22:30:10Z
published: 2026-10-16T22:30:10Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/reviews-get-data"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get Data

## 5. Get Data

POST
    /api/review/get

Retrieves full review records by their IDs. This endpoint supports additional non-standard parameters for embedding customer data and sanitizing review text content before display.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `feedbackIDs` | array<int> | Yes | One or more feedback IDs to retrieve. |
| `includeCustomers` | int | No | Set to `1` to embed the full `Customer` object inside each review record. The customer is resolved via `customerID` and merged into the response. |
| `pruneSensitiveInfo` | int | No | Set to `1` to automatically redact credit card numbers, phone numbers, and email addresses from the `feedback` text. Redacted values are replaced with asterisk patterns (e.g. `***@***.***` for emails). |
| `pruneProfanity` | int | No | Set to `1` to mask common profanity in the `feedback` text. When enabled, a boolean `profane` field is added to each record indicating whether any profanity was found and replaced. |

**Content Sanitization**
    When `pruneSensitiveInfo` is enabled, the following patterns are detected and masked:
    

- **Credit card numbers** — sequences of grouped digits (e.g. `4111-1111-1111-1111` becomes `****-****-****-****`)
- **Phone numbers** — common US phone formats are replaced with asterisks
- **Email addresses** — full RFC-style addresses are replaced with `***@***.***`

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
  "endpoint": "review",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the feedbackID of the affected record
  "propertyName": "result"
}}
```
