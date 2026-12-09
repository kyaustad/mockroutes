---
title: "Search / List"
slug: "units-search-list"
updated: 2026-10-16T22:30:16Z
published: 2026-10-16T22:30:16Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/units-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/unit/search

Returns a list of unit IDs (and optionally full records) matching the supplied filters. All filters are combined with AND logic. Results are ordered by `unitID ASC` and capped at 50,000 IDs.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `unitIDs` | int \| array<int> | No | Filter by one or more unit primary keys. Supports a single value or an array of values. |
| `officeIDs` | int \| array<int> | No | Filter by office ID(s). Restricts results to units belonging to customers in the specified offices. Defaults to the offices associated with your API credentials. Pass `0` to include all offices your key has access to. |
| `customerIDs` | int \| array<int> | No | Filter by customer ID(s). Returns only units that belong to the specified customer(s). |
| `includeData` | bool | No | If `1`, return full unit records in addition to IDs. **Limited to 1,000 rows per request**. |
| `dataLink` | bool | No | If `1`, includes any associated data link records nested under each unit record. |

### Business Rules

- Only units with `unitID &gt; 0` are returned (soft-deleted or placeholder records are excluded).
- Units are joined to the `customers` table, so only units belonging to valid customers are returned.
- Office-level access control is enforced: non-global API keys can only retrieve units belonging to customers in their authorized offices.
- When `includeData=1` is set but the result set exceeds 1,000 rows, excess IDs are returned in the `idsNoDataExported` array. Use the `get` endpoint to retrieve remaining data.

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
  "endpoint": "unit",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "unitIDs": [101, 102],
  "propertyName": "unitIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "unitIDsNoDataExported": [],
  "units": [
    {
      "unitID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "units"
}
```
