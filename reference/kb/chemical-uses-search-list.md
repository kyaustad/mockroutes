---
title: "Search / List"
slug: "chemical-uses-search-list"
updated: 2026-10-16T22:29:57Z
published: 2026-10-16T22:29:57Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/chemical-uses-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/chemicalUse/search

Returns a list of chemical use IDs (and optionally full records) that match the supplied filters. All filters are combined with AND logic. Results are ordered by `chemicalUseID ASC` and capped at **50,000 IDs**.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `chemicalUseIDs` | int\|array | No | Filter to one or more specific chemical use record IDs. Accepts a single integer or a comma-separated list. |
| `chemicalUseID` | int | No | Alias for `chemicalUseIDs`. Filter to a single chemical use record by its primary key. |
| `officeIDs` | int\|array | No | Filter to chemical uses associated with one or more offices. Accepts a single integer or a comma-separated list. If omitted, results are scoped to offices accessible by your API credentials. |
| `chemicalID` | int | No | Filter to uses of a specific chemical product. Returns all usage records where this chemical was applied. |
| `appointmentID` | int | No | Filter to chemical uses logged during a specific appointment. Useful for retrieving the full chemical application record for a single service visit. |
| `customerID` | int | No | Filter to all chemical uses at a specific customer's property. Returns records across all appointments and services for that customer. |
| `serviceID` | int | No | Filter to chemical uses associated with a specific service subscription. |
| `dateCreated` | date | No | Filter to chemical uses created on or after this date (`YYYY-MM-DD`). Useful for incremental data syncs. |
| `createdBy` | date | No | Filter by the creator or creation timestamp on the chemical ticket. |
| `dateUpdated` | date | No | Filter to chemical uses updated on or after this date (`YYYY-MM-DD`). Useful for detecting modifications since your last sync. |
| `includeData` | bool | No | If `1`, return full records in addition to IDs. **Limited to 1,000 rows per request.** When the result set exceeds 1,000 IDs, use a second call to `/get` with specific IDs. |

**Combining Filters**
    All filters are combined with AND logic. For example, passing both `customerID=500` and `chemicalID=42` returns only chemical uses where chemical #42 was applied at customer #500's property.
  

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
  "endpoint": "chemicalUse",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "chemicalUseIDs": [101, 102],
  "propertyName": "chemicalUseIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "chemicalUseIDsNoDataExported": [],
  "chemicalUses": [
    {
      "chemicalUseID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "chemicalUses"
}
```
