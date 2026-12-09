---
title: "Search / List"
slug: "employee-locations-search-list"
updated: 2026-10-16T22:30:03Z
published: 2026-10-16T22:30:03Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/employee-locations-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/employeeLocation/search

Returns a list of location IDs (and optionally full records) that match the supplied filters. All filters are combined with AND logic.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `locationIDs` | int | No | Filter by one or more location record IDs (primary key). |
| `employeeID` | int | No | Filter by the employee who performed the check-in. |
| `officeID` | int | No | Filter by office ID. |
| `time` | int | No | Filter by the Unix timestamp of the check-in. Supports range operators. |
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
  "endpoint": "employeeLocation",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "employeeLocationIDs": [101, 102],
  "propertyName": "employeeLocationIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "employeeLocationIDsNoDataExported": [],
  "employeeLocations": [
    {
      "locationID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "employeeLocations"
}
```
