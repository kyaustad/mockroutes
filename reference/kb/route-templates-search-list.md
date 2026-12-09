---
title: "Search / List"
slug: "route-templates-search-list"
updated: 2026-10-16T22:30:10Z
published: 2026-10-16T22:30:10Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/route-templates-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/routeTemplate/search

Returns a list of route template IDs (and optionally full records) matching the supplied filters. All filters are combined with AND logic.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `templateIDs` | int\|array | No | Filter by one or more template primary keys. |
| `templateID` | int | No | Alias for `templateIDs`. Filter by a single template ID. |
| `officeIDs` | int\|array | No | Filter by one or more office IDs that own the templates. |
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
  "endpoint": "routeTemplate",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "routeTemplateIDs": [101, 102],
  "propertyName": "routeTemplateIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "routeTemplateIDsNoDataExported": [],
  "routeTemplates": [
    {
      "templateID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "routeTemplates"
}
```
