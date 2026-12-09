---
title: "Search / List"
slug: "routes-search-list"
updated: 2026-10-16T22:30:10Z
published: 2026-10-16T22:30:10Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/routes-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/route/search

Returns a list of route IDs (and optionally full records) that match the supplied filters. All filters are combined with AND logic. If the `includeData` flag is set, the additional parameters from `getData` (`latitude`, `longitude`) can also be used.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `officeIDs` | int\|array | No | Filter routes to one or more office IDs. Accepts a single integer or an array of integers. |
| `routeIDs` | int\|array | No | Return specific routes by their IDs. Accepts a single integer or an array of integers. |
| `date` | date | No | Filter to routes on an exact date (`YYYY-MM-DD`). |
| `dateStart` | date | No | Filter to routes on or after this date (`YYYY-MM-DD`). Use with `dateEnd` for a date range. |
| `dateEnd` | date | No | Filter to routes on or before this date (`YYYY-MM-DD`). Use with `dateStart` for a date range. |
| `assignedTech` | int | No | Filter to routes assigned to a specific technician (employee ID). |
| `apiCanSchedule` | bool | No | Send as `1` to retrieve only routes that the API has permission to schedule for. When set, the query uses an INNER JOIN on scheduling permissions, excluding routes without API access. |
| `lastUpdated` | date | No | Filter to routes last updated on a specific date. |
| `dateUpdated` | date | No | Alias for `lastUpdated`. Filter to routes last updated on a specific date. |
| `employeeTeams` | int | No | Send with an employee ID to limit routes to those that the employee's team is assigned to via route scheduling settings. When used, routes assigned to the global sales team are also included (unless `excludeGlobalSalesTeam` is set). |
| `excludeGlobalSalesTeam` | int | No | Send as `1` to ignore routes available to the global sales team. Typically used with `employeeTeams` to restrict results strictly to team-assigned routes. |
| `groupTitle` | string | No | Filter by the title of the group associated with the route. |
| `lockedRoute` | int | No | Send as `0` to retrieve only unlocked routes. Send as `1` to retrieve only locked routes. When omitted, both locked and unlocked routes are returned. |
| `includeData` | bool | No | If `1`, return full route records in addition to IDs. **Limited to 1,000 records per request.** When set, the `latitude`, `longitude`, and `maxDistance` parameters from getData become available. |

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
  "endpoint": "route",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "routeIDs": [101, 102],
  "propertyName": "routeIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "routeIDsNoDataExported": [],
  "routes": [
    {
      "routeID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "routes"
}
```
