---
title: "Search / List"
slug: "forms-search-list"
updated: 2026-10-16T22:30:04Z
published: 2026-10-16T22:30:04Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/forms-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/form/search

Returns a list of form IDs (and optionally full records) that match the supplied filters. All filters are combined with AND logic.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `formIDs` | int | No | Filter by one or more form IDs (alias of `contractIDs`). |
| `contractIDs` | int | No | Filter by one or more contract IDs (primary key). |
| `officeIDs` | int | No | Filter by one or more office IDs. |
| `customerID` | int | No | Filter by customer ID. |
| `dateSigned` | date | No | Filter by the date the form was signed. |
| `dateAdded` | date | No | Filter by the date the form was added. |
| `unitID` | int | No | Filter by the unit ID associated with the form. |
| `employeeID` | int | No | Filter by the employee who created the form. |
| `documentState` | int | No | Filter by document state (e.g., WIP, COMPLETED). |
| `formTemplateID` | int | No | Filter by the template ID the form was created from. |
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
  "endpoint": "form",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "formIDs": [101, 102],
  "propertyName": "formIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "formIDsNoDataExported": [],
  "forms": [
    {
      "contractID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "forms"
}
```
