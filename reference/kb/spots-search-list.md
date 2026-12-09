---
title: "Search / List"
slug: "spots-search-list"
updated: 2026-10-16T22:30:12Z
published: 2026-10-16T22:30:12Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/spots-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/spot/search

Returns a list of spot IDs matching the supplied filters. If the `includeData` flag is set, full spot records are returned alongside the IDs. When `includeData=1`, the additional parameters from `getData` (latitude, longitude, maxDistance) can also be used.

**Result Limit**
    The search endpoint returns all matching spot IDs up to the system maximum of 50,000 rows. Filter results using `date`, `routeIDs`, or `officeIDs` to manage response size.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `officeIDs` | array<int> | No | Filter to spots belonging to specific office(s). |
| `spotIDs` | array<int> | No | Filter by specific spot primary keys. |
| `date` | date | No | Filter spots by date (`YYYY-MM-DD`). When provided without `routeID`/`routeIDs`, the system first resolves matching route IDs for the given date, then retrieves their spots. |
| `routeID` | int | No | Filter to spots on a specific route. |
| `routeIDs` | array<int> | No | Filter to spots on multiple routes. |
| `assignedTech` | int | No | Filter by the employee ID of the assigned technician. |
| `apiCanSchedule` | bool | No | Send as `1` to return only spots on routes where the API system type is authorized to schedule. |
| `reserved` | int | No | `1` = only reserved spots, `0` = only unreserved spots. Omit to return all. |
| `dateUpdated` | date | No | Filter by the date the route was last updated. |
| `includeData` | bool | No | If `1`, return full spot records alongside IDs. Enables additional parameters: `latitude`, `longitude`, `maxDistance`. |
| `skipBuild` | int | No | Set as `1` to skip processing of floating appointment spots. Returns less data with much less processing time. Use when you do not need the final computed spot position or distance metadata. Allowed values: `0`, `1`. |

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
  "endpoint": "spot",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "spotIDs": [101, 102],
  "propertyName": "spotIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "spotIDsNoDataExported": [],
  "spots": [
    {
      "spotID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "spots"
}
```
