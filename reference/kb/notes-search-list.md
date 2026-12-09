---
title: "Search / List"
slug: "notes-search-list"
updated: 2026-10-16T22:30:06Z
published: 2026-10-16T22:30:06Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/notes-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/note/search

Returns a list of note IDs (and optionally full records) matching the supplied filters. All filters are combined with AND logic. Results are ordered by `noteID ASC` and limited to a maximum of **50,000 IDs** per request.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `noteIDs` | int \| int[] | No | Filter to one or more specific note IDs. Accepts a single ID or a comma-separated list. |
| `officeIDs` | int \| int[] | No | Filter to notes belonging to customers in one or more offices. |
| `customerIDs` | int \| int[] | No | Filter to notes for one or more specific customers. |
| `date` | date | No | Filter by the note date. Supports date range syntax (e.g., `YYYY-MM-DD`). |
| `dateAdded` | date | No | Filter by the date the note was added to the system. |
| `typeIDs` | int \| int[] | No | Filter by note type (contact type ID). Note types are configured in **Admin > Preferences > Note Types**. |
| `employeeIDs` | int \| int[] | No | Filter to notes created by one or more specific employees. |
| `content` | string | No | Search within the note body text. Performs a substring match on the `notes` field. |
| `cancellationReason` | int | No | Filter by cancellation reason ID. Cancellation reasons are configured in **Admin > Preferences > Cancellation Reasons**. |
| `referenceID` | int | No | Filter to notes linked to a specific subscription ID. |
| `dateUpdated` | date | No | Filter by the last date the note record was updated. Useful for incremental sync workflows. |
| `includeData` | bool | No | If `1`, return full note records in addition to IDs. **Limited to 1,000 rows per request.** |

**Date Filters**
    Date-type filters support range syntax. Pass a single date for an exact match, or use comparison operators to define ranges (e.g., filtering notes updated since a specific date for incremental syncing).
  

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
  "endpoint": "note",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "noteIDs": [101, 102],
  "propertyName": "noteIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "noteIDsNoDataExported": [],
  "notes": [
    {
      "noteID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "notes"
}
```
