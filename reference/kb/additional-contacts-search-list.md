---
title: "Search / List"
slug: "additional-contacts-search-list"
updated: 2026-10-16T22:29:56Z
published: 2026-10-16T22:29:56Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/additional-contacts-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/additionalContact/search

Returns a list of additional contact IDs (and optionally full records) that match the supplied filters. All filters are combined with AND logic. Results are ordered by `additionalContactID ASC` and limited to 50,000 rows.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `additionalContactIDs` | array<int> | No | Filter to specific additional contact IDs. Accepts a comma-separated list or array. |
| `additionalContactID` | int | No | Filter to a single additional contact by primary key. |
| `officeIDs` | array<int> | No | Filter to contacts belonging to customers in specific offices. Accepts a comma-separated list or array. |
| `officeID` | int | No | Filter to contacts belonging to customers in a specific office. |
| `customerID` | int | No | Filter to contacts belonging to a specific customer. |
| `termiteReportID` | int | No | Filter to contacts tied to a specific WDO termite report. |
| `dateUpdated` | date | No | Filter to contacts last updated on or after this date (`YYYY-MM-DD`). Useful for incremental sync. |
| `dateCreated` | date | No | Filter to contacts created on or after this date (`YYYY-MM-DD`). |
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
  "endpoint": "additionalContact",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "additionalContactIDs": [101, 102],
  "propertyName": "additionalContactIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "additionalContactIDsNoDataExported": [],
  "additionalContacts": [
    {
      "additionalContactID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "additionalContacts"
}
```
