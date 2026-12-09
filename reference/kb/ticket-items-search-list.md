---
title: "Search / List"
slug: "ticket-items-search-list"
updated: 2026-10-16T22:30:14Z
published: 2026-10-16T22:30:14Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/ticket-items-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/ticketItem/search

Returns a list of ticket item IDs (and optionally full records) matching the supplied filters. All filters are combined with AND logic.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `itemIDs` | int\|array | No | Filter by one or more ticket item IDs. |
| `officeIDs` | int\|array | No | Filter by one or more office IDs. |
| `officeID` | int | No | Filter by a single office ID (alias for `officeIDs`). |
| `ticketID` | int | No | Filter by a single ticket (invoice) ID. |
| `ticketIDs` | int\|array | No | Filter by one or more ticket IDs. |
| `productID` | int | No | Filter by product ID. |
| `serviceID` | int | No | Filter by service type ID. |
| `glNumber` | int | No | Filter by general ledger account number. |
| `creditTo` | int | No | Filter by the employee ID credited for the item. |
| `dateUpdated` | date | No | Filter by date updated. |
| `dateCreated` | date | No | Filter by date created. |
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
  "endpoint": "ticketItem",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "ticketItemIDs": [101, 102],
  "propertyName": "ticketItemIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "ticketItemIDsNoDataExported": [],
  "ticketItems": [
    {
      "itemID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "ticketItems"
}
```
