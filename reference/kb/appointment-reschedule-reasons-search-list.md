---
title: "Search / List"
slug: "appointment-reschedule-reasons-search-list"
updated: 2026-10-16T22:29:56Z
published: 2026-10-16T22:29:56Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/appointment-reschedule-reasons-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/appointmentRescheduleReason/search

Returns a list of reschedule reason IDs (and optionally full records) matching the supplied filters. All filters are combined with AND logic.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `rescheduleReasonID` | int | No | Filter by a single reschedule reason ID. |
| `rescheduleReasonIDs` | array<int> | No | Filter by multiple reschedule reason IDs. |
| `officeID` | int | No | Filter by a single office ID. |
| `officeIDs` | array<int> | No | Filter by multiple office IDs. |
| `visible` | int | No | Filter by visibility (`1` = visible, `0` = hidden). |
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
  "endpoint": "appointmentRescheduleReason",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "appointmentRescheduleReasonIDs": [101, 102],
  "propertyName": "appointmentRescheduleReasonIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "appointmentRescheduleReasonIDsNoDataExported": [],
  "appointmentRescheduleReasons": [
    {
      "rescheduleReasonID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "appointmentRescheduleReasons"
}
```
