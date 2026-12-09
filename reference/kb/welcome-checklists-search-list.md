---
title: "Search / List"
slug: "welcome-checklists-search-list"
updated: 2026-10-16T22:30:16Z
published: 2026-10-16T22:30:16Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/welcome-checklists-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/welcomeChecklist/search

Returns a list of appointment IDs (and optionally full checklist records) that match the supplied filters. All filters are combined with AND logic.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `officeIDs` | int\|array | No | Filter by office ID(s). Accepts a single ID or an array. |
| `appointmentIDs` | int\|array | No | Filter by appointment ID(s) (primary key). |
| `customerIDs` | int\|array | No | Filter by customer ID(s). |
| `dateUpdatedStart` | datetime | No | Inclusive lower bound (`&gt;=`) on `dateUpdated`. Records with a `NULL dateUpdated` are excluded. |
| `dateUpdatedEnd` | datetime | No | Inclusive upper bound (`&lt;=`) on `dateUpdated`. Records with a `NULL dateUpdated` are excluded. |
| `includeData` | bool | No | If `1`, return full records in addition to IDs. **Limited to 1,000 rows per request.** |

**NULL dateUpdated**
    `dateUpdated` is `NULL` for checklist records that predate this field's introduction. Both `dateUpdatedStart` and `dateUpdatedEnd` exclude those records, so an incremental sync based solely on this filter will never surface them — do a one-time backfill using `appointmentIDs` or `customerIDs` first.
  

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
  "endpoint": "welcomeChecklist",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "appointmentIDs": [5001, 5002],
  "propertyName": "appointmentIDs"
}}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "appointmentIDsNoDataExported": [],
  "welcomeChecklists": [
    {
      "appointmentID": "5001",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "welcomeChecklists"
}}
```
