---
title: "Search / List"
slug: "generic-flags-search-list"
updated: 2026-10-16T22:30:04Z
published: 2026-10-16T22:30:04Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/generic-flags-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/genericFlag/search

Returns a list of generic flag IDs (and optionally full records) matching the supplied filters. All filters are combined with AND logic. When filtering by `officeIDs`, global flags (`officeID = -1`) are automatically included in the results.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `genericFlagIDs` | array<int> | No | Filter to specific flag IDs. Pass as a comma-separated list or array. |
| `officeIDs` | array<int> | No | Filter to flags belonging to specific offices. Global flags (`officeID = -1`) are automatically appended to the filter. |
| `code` | string | No | Filter by exact flag code match. |
| `description` | string | No | Filter by flag description. |
| `status` | int | No | Filter by status: `1` = Active, `0` = Inactive. |
| `type` | string | No | Filter by entity type: `CUST`, `SUBS`, `APPT`, `EQAS`, `REGN`, or `AFN`. |
| `dateCreated` | date | No | Filter by creation date. Supports date range operators. |
| `dateUpdated` | date | No | Filter by last-updated date. Supports date range operators. |
| `includeData` | bool | No | If `1`, return full records in addition to IDs. **Limited to 1,000 rows per request.** |

**Global Flag Inclusion**
    When using the `officeIDs` filter, the system automatically appends `-1` (global) to your filter values. This ensures that global flags are always returned alongside office-specific flags.
  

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
  "endpoint": "genericFlag",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "genericFlagIDs": [101, 102],
  "propertyName": "genericFlagIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "genericFlagIDsNoDataExported": [],
  "genericFlags": [
    {
      "genericFlagID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "genericFlags"
}
```
