---
title: "Search / List"
slug: "documents-search-list"
updated: 2026-10-16T22:30:03Z
published: 2026-10-16T22:30:03Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/documents-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/document/search

Returns a list of document upload IDs (and optionally full records) that match the supplied filters. All filters are combined with AND logic. Results are ordered by `uploadID` ascending and limited to 50,000 IDs per request.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `uploadIDs` | array<int> | No | Filter to specific document IDs. Pass as a comma-separated list or array. |
| `officeIDs` | array<int> | No | Filter to documents belonging to specific offices. Accepts multiple IDs. |
| `officeID` | int | No | Filter to documents in a single office. Use `officeIDs` for multiple offices. |
| `customerIDs` | array<int> | No | Filter to documents associated with specific customers. Accepts multiple IDs. |
| `customerID` | int | No | Filter to documents for a single customer. |
| `appointmentIDs` | array<int> | No | Filter to documents associated with specific appointments. |
| `appointmentID` | int | No | Filter to documents for a single appointment. |
| `formTemplateID` | int | No | Filter to documents generated from a specific form template. Useful for pulling all documents of a specific form type (e.g., all WDI reports). |
| `dateAdded` | date | No | Filter by upload date. Supports date range operators (`YYYY-MM-DD`). |
| `dateUpdated` | date | No | Filter by last update date. Supports date range operators (`YYYY-MM-DD`). |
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
  "endpoint": "document",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "documentIDs": [101, 102],
  "propertyName": "documentIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "documentIDsNoDataExported": [],
  "documents": [
    {
      "uploadID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "documents"
}
```
