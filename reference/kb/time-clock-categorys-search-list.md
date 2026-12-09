---
title: "Search / List"
slug: "time-clock-categorys-search-list"
updated: 2026-10-16T22:30:16Z
published: 2026-10-16T22:30:16Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/time-clock-categorys-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/timeClockCategory/search

Returns a list of clock category IDs (and optionally full records) matching the supplied filters. All filters are combined with AND logic. Results are ordered by `clockCategoryID` ascending and limited to 50,000 rows.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `clockCategoryIDs` | int \| array<int> | No | Filter by one or more clock category primary keys. |
| `timeClockCategoryIDs` | int \| array<int> | No | Alias for `clockCategoryIDs`. Filters by primary key. |
| `officeIDs` | int \| array<int> | No | Filter by office ID(s). Global categories (`officeID = -1`) are automatically included when this filter is provided. |
| `visible` | int | No | Filter by visibility. `1` = visible to staff, `0` = hidden. |
| `allowOnClockIn` | int | No | Filter by whether the category is allowed on initial clock-in. `1` = allowed, `0` = not allowed. |
| `systemReserved` | int | No | Filter by system-reserved status. `1` = system reserved, `0` = user-defined. |
| `paid` | int | No | Filter by paid status. `1` = paid categories, `0` = unpaid categories. |
| `dateUpdated` | date | No | Filter by the date the category was last updated. Supports standard date comparison operators. |
| `includeData` | int | No | If `1`, return full records in addition to IDs. **Limited to 1,000 rows per request when enabled.** |

**Global Category Behavior**
    When the `officeIDs` filter is provided, the API automatically appends `-1` (global) to the list. This ensures system-wide categories are always returned alongside office-specific ones.
  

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
  "endpoint": "timeClockCategory",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "timeClockCategoryIDs": [101, 102],
  "propertyName": "timeClockCategoryIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "timeClockCategoryIDsNoDataExported": [],
  "timeClockCategorys": [
    {
      "clockCategoryID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "timeClockCategorys"
}
```
