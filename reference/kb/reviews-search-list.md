---
title: "Search / List"
slug: "reviews-search-list"
updated: 2026-10-16T22:30:10Z
published: 2026-10-16T22:30:10Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/reviews-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/review/search

Returns a list of feedback IDs matching the supplied filters. All filters are combined with AND logic. Results are ordered by `feedbackID` ascending, limited to 50,000 records per request.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `feedbackIDs` | array<int> | No | Filter by one or more specific feedback IDs. |
| `officeIDs` | array<int> | No | Filter to reviews belonging to specific offices. Defaults to offices associated with the API key. |
| `customerIDs` | array<int> | No | Filter to reviews from specific customers. |
| `appointmentIDs` | array<int> | No | Filter to reviews for specific service appointments. |
| `date` | date | No | Filter reviews by the date/time the feedback was given. Supports date-range syntax. |
| `starRating` | int | No | Filter to reviews with a specific star rating (1-5). |
| `favorable` | int | No | Filter by favorability. `1` = favorable reviews only, `0` = unfavorable only. |
| `includeData` | bool | No | If `1`, return full records in addition to IDs. **Limited to 1,000 rows per request.** |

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
  "endpoint": "review",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "reviewIDs": [101, 102],
  "propertyName": "reviewIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "reviewIDsNoDataExported": [],
  "reviews": [
    {
      "feedbackID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "reviews"
}
```
