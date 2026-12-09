---
title: "Summary"
slug: "reviews-summary"
updated: 2026-10-16T22:30:10Z
published: 2026-10-16T22:30:10Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/reviews-summary"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Summary

## 6. Summary

POST
    /api/review/summary

Returns aggregated review statistics, including star-rating distribution, average rating, and breakdowns by city and zip code. This endpoint joins the `customerFeedback` table with the `customers` table to provide geographic segmentation of review data.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `officeIDs` | array<int> | No | Filter to reviews from specific offices. Defaults to the office associated with the API key. |
| `customerIDs` | array<int> | No | Filter to reviews from specific customers. |
| `zipCodes` | array | No | Filter to customers in specific zip codes. Zip codes are resolved from the customer's address. |
| `cities` | array | No | Filter to customers in specific cities. Cities are resolved from the customer's address. |
| `startTime` | datetime | No | Left bound (inclusive) for the feedback timestamp. Format: `YYYY-MM-DD HH:MM:SS` or any `strtotime`-compatible string. |
| `endTime` | datetime | No | Right bound (inclusive) for the feedback timestamp. Format: `YYYY-MM-DD HH:MM:SS` or any `strtotime`-compatible string. |

### Response Structure

| Field | Type | Description |
| --- | --- | --- |
| `stars` | object | Object mapping each star rating (1-5) to the count of reviews with that rating. All five keys are always present, even if the count is zero. |
| `cities` | object | Object keyed by city name. Each value contains `city` (string), `num` (review count), and `average` (average star rating for that city). |
| `zips` | object | Object keyed by zip code. Each value contains `zip` (string), `num` (review count), and `average` (average star rating for that zip). |
| `average` | float | Weighted average star rating across all matching reviews. Returns `0` if no reviews match the filters. |

### Response

**Nested Under `result`**
    Unlike `search`/`get`, this action doesn't spread `stars`/`cities`/`zips`/`average` as top-level response properties — they're nested inside a single `result` object, per the standard custom-action response convention (`propertyName` tells you which key to read).
  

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
  "requestAction": "summary",
  "endpoint": "review",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 4,
  "result": {
    "stars": { "1": 12, "2": 8, "3": 20, "4": 65, "5": 140 },
    "cities": {
      "Dallas": { "city": "Dallas", "num": 80, "average": 4.4 }
    },
    "zips": {
      "75252": { "zip": "75252", "num": 30, "average": 4.6 }
    },
    "average": 4.28
  },
  "propertyName": "result"
}}
```
