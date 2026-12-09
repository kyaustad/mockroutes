---
title: "Search / List"
slug: "diagrams-search-list"
updated: 2026-10-16T22:30:01Z
published: 2026-10-16T22:30:01Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/diagrams-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/diagram/search

Returns a list of diagram IDs (and optionally full records) that match the supplied filters. All filters are combined with AND logic. Results are ordered by `diagramID ASC` and limited to a maximum of 50,000 IDs per request.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `diagramIDs` | int / array | No | Filter to one or more specific diagram IDs. Pass a single value or a comma-separated list. |
| `officeIDs` | int / array | No | Filter to diagrams belonging to customers in the specified office(s). Must be within the offices authorized for your API credentials. |
| `officeID` | int | No | Filter to diagrams belonging to customers in a single office. Alias for `officeIDs` when filtering by a single office. |
| `customerID` | int | No | Filter to diagrams belonging to a specific customer. |
| `dateUpdated` | date | No | Filter to diagrams updated on or after this date. Useful for incremental synchronization workflows. |
| `diagramType` | string | No | Filter by diagram classification. Accepted values: `WDO` or `PROPERTY ESTIMATION`. |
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
  "endpoint": "diagram",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "diagramIDs": [101, 102],
  "propertyName": "diagramIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "diagramIDsNoDataExported": [],
  "diagrams": [
    {
      "diagramID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "diagrams"
}
```
