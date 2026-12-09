---
title: "Search / List"
slug: "employees-search-list"
updated: 2026-10-16T22:30:03Z
published: 2026-10-16T22:30:03Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/employees-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/employee/search

Returns a list of employee IDs (and optionally full records) matching the supplied filters. All filters are combined with AND logic. By default, only **active** employees are returned unless the `active` parameter is explicitly set.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `officeIDs` | int\|array | No | Filter by one or more office IDs. Defaults to the offices associated with your API key. |
| `active` | int | No | Filter by active status. `1`: Active (default), `0`: Inactive. |
| `employeeIDs` | int\|array | No | Filter by one or more employee IDs. |
| `employeeID` | int | No | Filter by a single employee ID. |
| `yearsExperience` | int | No | Filter by years of experience. Typically used for sales reps to distinguish rookies from veterans. |
| `fname` | string | No | Filter by first name (exact match). |
| `lname` | string | No | Filter by last name (exact match). |
| `type` | int | No | Filter by employee type. `0`: Office Staff, `1`: Technician, `2`: Sales Rep. |
| `employeeLink` | string | No | Filter by the external employee link identifier. |
| `roamingRep` | int | No | Filter by roaming-rep master account ID. |
| `teamID` | int | No | Filter by team membership (any team). |
| `primaryTeam` | int | No | Filter by primary team ID. |
| `phone` | string | No | Filter by phone number. |
| `email` | string | No | Filter by email address. |
| `accessControlProfileID` | int | No | Filter by access-control profile ID. |
| `username` | string | No | Filter by login username. |
| `dateUpdated` | string | No | Filter by the date the employee was last updated. Useful for incremental syncs. |
| `dateUpdatedStart` | date | No | Include employees updated on or after this datetime (inclusive, `&gt;=`). Records with a `NULL dateUpdated` are treated as `1000-01-01 00:00:00`. |
| `includeData` | int | No | If `1`, return full employee records in addition to IDs. **Limited to 1,000 rows per request.** |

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
  "endpoint": "employee",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "employeeIDs": [101, 102],
  "propertyName": "employeeIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "employeeIDsNoDataExported": [],
  "employees": [
    {
      "employeeID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "employees"
}
```
