---
title: "Search / List"
slug: "conditions-search-list"
updated: 2026-10-16T22:29:59Z
published: 2026-10-16T22:29:59Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/conditions-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/condition/search

Returns a list of condition IDs (and optionally full records) that match the supplied filters. All filters are combined with AND logic. Results are ordered by `conditionID` ascending and limited to 50,000 IDs per request.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `conditionIDs` | array<int> | No | Filter to specific condition IDs. |
| `officeIDs` | array<int> | No | Filter by office (resolved via the owning customer's `officeID`). |
| `customerIDs` | array<int> | No | Filter to conditions belonging to specific customers. |
| `structureIDs` | array<int> | No | Filter to conditions tied to specific structures. |
| `conditionTypeIDs` | array<int> | No | Filter by condition type (e.g., termites, rodents, moisture). |
| `resolved` | int | No | `0` = Open, `1` = Resolved. Defaults to returning both `[0, 1]`. |
| `severity` | int | No | `0` = Low, `1` = Medium, `2` = High. |
| `responsibleParty` | int | No | `-1` = None, `0` = Customer, `1` = Company. |
| `dateFoundStart` | date | No | Start of a `dateFound` range (`&gt;=`). Format `YYYY-MM-DD`. |
| `dateFoundEnd` | date | No | End of a `dateFound` range (`&lt;=`). Format `YYYY-MM-DD`. |
| `dateResolvedStart` | date | No | Start of a `dateResolved` range (`&gt;=`). |
| `dateResolvedEnd` | date | No | End of a `dateResolved` range (`&lt;=`). |
| `appointmentAdded` | int | No | Filter to conditions added during a specific appointment. |
| `includeData` | bool | No | If `1`, return full records in addition to IDs. **Limited to 1,000 rows per request.** |
| `includeRecommendedServices` | bool | No | If `1`, nest each condition's list of recommended services as `recommendedServices`. Requires `includeData=1` to have any effect. |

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
  "endpoint": "condition",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "conditionIDs": [1001, 1002],
  "propertyName": "conditionIDs"
}
```

**Response with includeData = 1**
    When `includeData=1`, the response includes the full record array in addition to the ID list.
  

```
{
  // ... all standard fields above ...
  "conditionIDsNoDataExported": [],
  "conditions": [
    {
      "conditionID": "1001",
      /* ... full record fields per data model ... */
      "recommendedServices": [ /* present if includeRecommendedServices=1 */ ]
    }
  ],
  "propertyNameData": "conditions"
}
```
