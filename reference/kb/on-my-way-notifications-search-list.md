---
title: "Search / List"
slug: "on-my-way-notifications-search-list"
updated: 2026-10-16T22:30:08Z
published: 2026-10-16T22:30:08Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/on-my-way-notifications-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/onMyWayNotification/search

Returns a list of notification IDs (and optionally full records) that match the supplied filters. All filters are combined with AND logic.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `onMyWayNotificationID` | int | No | Filter by primary key. |
| `appointmentID` | int | No | Filter by the associated appointment. |
| `employeeID` | int | No | Filter by the employee (technician) who sent the notification. |
| `customerID` | int | No | Filter by the customer who received the notification. |
| `dateCreated` | datetime | No | Filter by notification creation date. Supports date range operators. |
| `dateUpdated` | datetime | No | Filter by last update date. Supports date range operators. |
| `includeData` | int | No | If `1`, return full records in addition to IDs. **Limited to 1,000 rows per request.** |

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
  "endpoint": "onMyWayNotification",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "onMyWayNotificationIDs": [101, 102],
  "propertyName": "onMyWayNotificationIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "onMyWayNotificationIDsNoDataExported": [],
  "onMyWayNotifications": [
    {
      "onMyWayNotificationID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "onMyWayNotifications"
}
```
