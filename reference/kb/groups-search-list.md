---
title: "Search / List"
slug: "groups-search-list"
updated: 2026-10-16T22:30:04Z
published: 2026-10-16T22:30:04Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/groups-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/group/search

Returns a list of group IDs (and optionally full records) that match the supplied filters. All filters are combined with AND logic. Results are ordered by `groupID ASC` and limited to 50,000 rows.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `groupIDs` | int \| int[] | No | Filter by one or more group IDs. Accepts a single integer or a comma-separated list. |
| `groupID` | int | No | Alias for `groupIDs`. Filter by a single group primary key. |
| `officeIDs` | int \| int[] | No | Filter to groups belonging to one or more offices. The office is determined through the associated day record. Only offices accessible to your API credentials are allowed. |
| `date` | date | No | Filter by the date on the associated day record (`YYYY-MM-DD`). Useful for retrieving all groups scheduled on a specific calendar day. |
| `dateUpdated` | date | No | Filter by the date the group was last updated (`YYYY-MM-DD`). Useful for delta synchronization workflows. |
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
  "endpoint": "group",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "groupIDs": [101, 102],
  "propertyName": "groupIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "groupIDsNoDataExported": [],
  "groups": [
    {
      "groupID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "groups"
}
```
