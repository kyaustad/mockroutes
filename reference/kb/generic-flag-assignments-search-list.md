---
title: "Search / List"
slug: "generic-flag-assignments-search-list"
updated: 2026-10-16T22:30:04Z
published: 2026-10-16T22:30:04Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/generic-flag-assignments-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 5. Search / List

POST
    /api/genericFlagAssignment/search

Returns a list of generic flag assignment IDs (and optionally full records) matching the supplied filters. All filters are combined with AND logic. Results are ordered by `genericFlagAssignmentID` ascending and capped at 50,000 IDs.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `genericFlagAssignmentIDs` | array<int> | No | Filter to specific flag assignment IDs. Pass as a comma-separated list or array. |
| `genericFlagIDs` | array<int> | No | Filter to assignments of specific generic flags. Useful for finding all entities tagged with a particular flag. |
| `entityIDs` | array<int> | No | Filter to assignments on specific entities. Combine with `type` to target a specific entity kind. |
| `type` | string | No | Filter by entity type. One of: `CUST`, `APPT`, `SUBS`, `EQAS`, `REGN`. |
| `officeIDs` | array<int> | No | Filter to flag assignments belonging to specific offices (based on the parent generic flag's office). |
| `officeID` | int | No | Filter to a single office. Alias for `officeIDs` when only one office is needed. |
| `dateCreated` | date | No | Filter by creation date. Supports date range operators (e.g., `YYYY-MM-DD`). |
| `dateUpdated` | date | No | Filter by last-updated date. Useful for incremental synchronization workflows. |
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
  "endpoint": "genericFlagAssignment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "genericFlagAssignmentIDs": [101, 102],
  "propertyName": "genericFlagAssignmentIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "genericFlagAssignmentIDsNoDataExported": [],
  "genericFlagAssignments": [
    {
      "genericFlagAssignmentID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "genericFlagAssignments"
}
```
