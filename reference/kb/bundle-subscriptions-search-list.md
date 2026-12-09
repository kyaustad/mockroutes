---
title: "Search / List"
slug: "bundle-subscriptions-search-list"
updated: 2026-10-16T22:29:57Z
published: 2026-10-16T22:29:57Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/bundle-subscriptions-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/bundleSubscription/search

Returns a list of bundle subscription IDs (and optionally full records) matching the supplied filters. All filters are combined with AND logic. Results are ordered by `bundleSubscriptionID ASC` and limited to 50,000 IDs per request.

### Request Parameters (Filters)

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `officeIDs` | int \| int[] | No | Filter to bundles managed by the specified office(s). Accepts a single ID or a comma-separated list. |
| `bundleSubscriptionIDs` | int \| int[] | No | Filter to specific bundle subscription IDs. |
| `serviceBundleTemplateIDs` | int \| int[] | No | Filter to bundles created from the specified template(s). |
| `subscriptionIDs` | int \| int[] | No | Filter to bundles linked to the specified subscription(s). |
| `parentBundleIDs` | int \| int[] | No | Filter to child bundles of the specified parent bundle(s). |
| `customerIDs` | int \| int[] | No | Filter to bundles belonging to the specified customer(s). |
| `isBundleBilling` | int | No | Filter by bundle billing mode: `0` = per-service billing, `1` = consolidated bundle billing. |
| `dateCreated` | date | No | Exact date filter on creation date. |
| `dateCreatedStart` | date | No | Return bundles created on or after this date (`YYYY-MM-DD`). |
| `dateCreatedEnd` | date | No | Return bundles created on or before this date (`YYYY-MM-DD`). |
| `dateUpdated` | date | No | Exact date filter on last-updated date. |
| `dateUpdatedStart` | date | No | Return bundles updated on or after this date (`YYYY-MM-DD`). |
| `dateUpdatedEnd` | date | No | Return bundles updated on or before this date (`YYYY-MM-DD`). |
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
  "endpoint": "bundleSubscription",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "bundleSubscriptionIDs": [101, 102],
  "propertyName": "bundleSubscriptionIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "bundleSubscriptionIDsNoDataExported": [],
  "bundleSubscriptions": [
    {
      "bundleSubscriptionID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "bundleSubscriptions"
}
```
