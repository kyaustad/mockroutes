---
title: "Search / List"
slug: "contracts-search-list"
updated: 2026-10-16T22:29:59Z
published: 2026-10-16T22:29:59Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/contracts-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/contract/search

Returns a list of contract IDs (and optionally full records) matching the supplied filters. All filters are combined with AND logic. Results are ordered by `contractID ASC` and limited to 50,000 records.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `officeIDs` | int\|array | No | Filter contracts to those belonging to customers in the specified office(s). Accepts a single ID or comma-separated list. |
| `contractIDs` | int\|array | No | Filter to specific contract IDs. Accepts a single ID or comma-separated list. |
| `customerIDs` | int\|array | No | Filter to contracts belonging to the specified customer(s). |
| `subscriptionIDs` | int\|array | No | Filter to contracts linked to the specified subscription(s). |
| `dateSigned` | date | No | Filter by the date the contract was signed. Supports date range syntax. |
| `dateAdded` | date | No | Filter by the date the contract was added. Supports date range syntax. |
| `dateUpdated` | date | No | Filter by the date the contract was last updated. Supports date range syntax. |
| `includeData` | bool | No | If `1`, return full records in addition to IDs. **Limited to 1,000 rows per request.** |

**Automatic Filter**
    The search endpoint automatically excludes form-template-based documents (`formTemplateID &gt; 0`), returning only standard contracts.
  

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
  "endpoint": "contract",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "contractIDs": [101, 102],
  "propertyName": "contractIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "contractIDsNoDataExported": [],
  "contracts": [
    {
      "contractID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "contracts"
}
```
