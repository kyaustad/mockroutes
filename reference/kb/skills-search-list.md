---
title: "Search / List"
slug: "skills-search-list"
updated: 2026-10-16T22:30:12Z
published: 2026-10-16T22:30:12Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/skills-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/skill/search

Returns a list of skill IDs (and optionally full records) that match the supplied filters. All filters are combined with AND logic. Results are ordered by `skillID ASC` and limited to 50,000 IDs.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `skillIDs` | int \| array<int> | No | Filter to one or more specific skill IDs. |
| `skillID` | int | No | Alias for `skillIDs`. Filter to a single skill by its primary key. |
| `officeIDs` | int \| array<int> | No | Filter to skills belonging to the specified office(s). Skills with `officeID = -1` (global) are included automatically when retrieving data. |
| `includeData` | bool | No | If `1`, return full skill records in addition to IDs. **Data retrieval is limited to 1,000 rows per request.** |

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
  "endpoint": "skill",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "skillIDs": [101, 102],
  "propertyName": "skillIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "skillIDsNoDataExported": [],
  "skills": [
    {
      "skillID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "skills"
}
```
