---
title: "Search / List"
slug: "service-plan-rounds-search-list"
updated: 2026-10-16T22:30:10Z
published: 2026-10-16T22:30:10Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/service-plan-rounds-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/servicePlanRound/search

Returns a list of service plan round subscription IDs (and optionally full records) matching the supplied filters. Results are automatically scoped to subscriptions with `templateType = SERVICE_ROUND_TYPE` and `parentID &gt; 0`. All filters are combined with AND logic.

### Request Parameters

In addition to the round-specific filters below, all **subscription-level filters** are available (e.g., `officeIDs`, `customerIDs`, `subscriptionIDs`, `active`, `dateAdded`, `dateUpdated`, `serviceType`, etc.).

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `description` | string | No | Filter by the round description/abbreviation. |
| `startDate` | date | No | Filter by the round start date. |
| `endDate` | date | No | Filter by the round end date. |
| `skipped` | string | No | Filter by skip status. Values: `NOT_SKIPPED`, `MANUAL_SKIPPED`, `OMITTED`. |
| `dateSkipped` | date | No | Filter by the date the round was skipped or omitted. |
| `customerIDs` | int\|array | No | Filter by customer ID(s) (inherited from Subscriptions). |
| `officeIDs` | int\|array | No | Filter by office ID(s) (inherited from Subscriptions). |
| `active` | int\|array | No | Filter by active status. Defaults to `[0, 1]`. |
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
  "endpoint": "servicePlanRound",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "servicePlanRoundIDs": [101, 102],
  "propertyName": "servicePlanRoundIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "servicePlanRoundIDsNoDataExported": [],
  "servicePlanRounds": [
    {
      "subscriptionID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "servicePlanRounds"
}
```
