---
title: "Search / List"
slug: "changelogs-search-list"
updated: 2026-10-16T22:29:57Z
published: 2026-10-16T22:29:57Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/changelogs-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/changelog/search

Returns a list of changelog IDs (and optionally full records) that match the supplied filters. All filters are combined with AND logic. The search is limited to 50,000 IDs.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `officeIDs` | int\|array | No | Filter by office ID(s). Accepts a single ID or an array. |
| `employeeIDs` | int\|array | No | Filter by the employee(s) who made the change. |
| `classID` | int | No | Filter by record type, e.g. `8` for Customer or `7` for Subscription. The full list of values is in the classID Reference on the Changelogs overview page. |
| `referenceID` | int | No | Filter by the ID of the specific record that was changed. |
| `dateChanged` | date | No | Filter by exact date the changelog was created. |
| `dateChangedStart` | date | No | Start of date range for when changes were made (inclusive, `&gt;=`). |
| `dateChangedEnd` | date | No | End of date range for when changes were made (inclusive, `&lt;=`). |
| `changeIDs` | int\|array | No | Filter by specific changelog primary key(s). |
| `changelogIDs` | int\|array | No | Alias for `changeIDs`. |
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
  "endpoint": "changelog",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "changelogIDs": [101, 102],
  "propertyName": "changelogIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "changelogIDsNoDataExported": [],
  "changelogs": [
    {
      "changeID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "changelogs"
}
```
