---
title: "Search / List"
slug: "service-types-search-list"
updated: 2026-10-16T22:30:12Z
published: 2026-10-16T22:30:12Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/service-types-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/serviceType/search

Returns a list of service type IDs (and optionally full records) matching the supplied filters. All filters are combined with AND logic. Results are ordered by `typeID ASC` and limited to a maximum of 50,000 records.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `officeIDs` | int\|array | No | Filter to service types belonging to specific offices. Accepts a single ID or a comma-separated list. Remember that global types have `officeID = -1`. |
| `typeIDs` | int\|array | No | Filter to specific service type IDs. Accepts a single ID or a comma-separated list. |
| `description` | string | No | Filter by the service type description. Matches the exact string value. |
| `category` | string | No | Filter by service type category (e.g., "Pest Control", "Lawn Care"). |
| `reservice` | int | No | Filter by reservice flag. Pass `1` to return only reservice types, or `0` for non-reservice types. |
| `sentricon` | int | No | Filter by Sentricon flag. Pass `1` to return only Sentricon service types. |
| `templateType` | string | No | Filter by service type template classification. Accepted values: `SERVICE_TYPE`, `SERVICE_PLAN_TYPE`, `SERVICE_ROUND_TYPE`. |
| `includeData` | int | No | If `1`, return full records in addition to IDs. **Limited to 1,000 rows per request.** |

**Automatic Filter**
    The search endpoint automatically excludes records where `typeID &lt;= 0`, ensuring that only valid service type records are returned.
  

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
  "endpoint": "serviceType",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "serviceTypeIDs": [101, 102],
  "propertyName": "serviceTypeIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "serviceTypeIDsNoDataExported": [],
  "serviceTypes": [
    {
      "typeID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "serviceTypes"
}
```
