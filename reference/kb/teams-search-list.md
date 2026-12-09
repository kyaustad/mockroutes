---
title: "Search / List"
slug: "teams-search-list"
updated: 2026-10-16T22:30:14Z
published: 2026-10-16T22:30:14Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/teams-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/team/search

Returns a list of team IDs (and optionally full records) matching the supplied filters. All filters are combined with AND logic.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `teamID` | int | No | Filter by a specific team ID. |
| `officeIDs` | int\|array | No | Filter by one or more office IDs. |
| `name` | string | No | Filter by team name. |
| `type` | int | No | Team type filter. `0` = Office Team, `2` = Sales Team. **Defaults to 2 (Sales Team) if not specified.** |
| `teamLeader` | int | No | Filter by the employee ID of the team leader. |
| `employeeIDs` | int\|array | No | Filter teams that contain the specified employee ID(s). |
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
  "endpoint": "team",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "teamIDs": [101, 102],
  "propertyName": "teamIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "teamIDsNoDataExported": [],
  "teams": [
    {
      "teamID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "teams"
}
```
