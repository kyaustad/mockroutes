---
title: "Search / List"
slug: "appointments-search-list"
updated: 2026-10-16T22:29:56Z
published: 2026-10-16T22:29:56Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/appointments-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/appointment/search

Returns a list of appointment IDs (and optionally full records) matching the supplied filters. All filters are combined with AND logic. By default, only appointments with status `0` (Pending) or `1` (Completed) are returned unless you explicitly pass the `status` filter.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `officeID` | int | No | Filter by a single office ID. |
| `officeIDs` | array<int> | No | Filter by multiple office IDs. |
| `appointmentIDs` | array<int> | No | Filter to specific appointment IDs. |
| `status` | int | No | Filter by appointment status. Accepted values: `-2` (Rescheduled), `-1` (Cancelled), `0` (Pending), `1` (Completed), `2` (No Show). Defaults to `[0, 1]` if not provided. |
| `customerIDs` | array<int> | No | Filter by customer IDs to retrieve all appointments for specific customers. |
| `subscriptionIDs` | array<int> | No | Filter by subscription IDs. Appointments attached to subscriptions inherit pricing templates and update the subscription's next service date upon completion. Re-services and stand-alone services are not attached to subscriptions. |
| `spotIDs` | array<int> | No | Filter by the spot (time-slot) IDs the appointments are assigned to. |
| `routeIDs` | array<int> | No | Filter by route IDs to retrieve all appointments on specific routes. |
| `serviceIDs` | array<int> | No | Filter by service type ID. Reference the `servicetypes` endpoint for available options. |
| `date` | date | No | Filter by the exact scheduled date (`YYYY-MM-DD`). |
| `dateStart` | date | No | Filter to appointments scheduled on or after this date (inclusive). |
| `dateEnd` | date | No | Filter to appointments scheduled on or before this date (inclusive). |
| `dateAdded` | date | No | Filter by the exact date the appointment was created. |
| `dateAddedStart` | date | No | Filter to appointments created on or after this date. |
| `dateAddedEnd` | date | No | Filter to appointments created on or before this date. |
| `dateCompleted` | date | No | Filter by the date the appointment was marked as completed (the action date, not necessarily the scheduled date). |
| `dateCancelled` | date | No | Filter by cancellation date. |
| `dateUpdated` | date | No | Filter by the date the appointment was last modified. Useful for incremental sync patterns. |
| `servicedBy` | int | No | Filter by the employee ID of the technician who serviced the appointment. |
| `completedBy` | int | No | Filter by the employee ID who marked the appointment as completed (not necessarily the servicing tech). |
| `cancelledBy` | int | No | Filter by the employee ID who cancelled the appointment. |
| `assignedTech` | int | No | Filter by the assigned technician's employee ID. |
| `employeeIDs` | array<int> | No | Filter by the employee ID who owns the appointment. |
| `additionalTechs` | int | No | Filter by the employee ID of an additional technician on the appointment. |
| `salesAnchor` | int | No | Filter for initial (sales anchor) appointments. `1` = only initial appointments connected to a subscription. **Note:** the search parameter is named `salesAnchor`, but the same field is returned as `isInitial` in appointment records. |
| `salesTeamID` | int | No | Filter by the sales team that sold the appointment. |
| `targetPests` | int | No | Filter by target insect ID. IDs can be found in Admin > Preferences > Service Related > Target Issues. |
| `originalAppointmentID` | int | No | Filter to find rescheduled appointments created from a specific original appointment. |
| `welcomeChecklistCompletionMin` | int | No | Filter for appointments whose Welcome Checklist completion percentage is greater than or equal to this value (`0`–`100`). Pair with `welcomeChecklistCompletionMax` to bound a range. |
| `welcomeChecklistCompletionMax` | int | No | Filter for appointments whose Welcome Checklist completion percentage is less than or equal to this value (`0`–`100`). Pair with `welcomeChecklistCompletionMin` to bound a range. |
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
  "endpoint": "appointment",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "appointmentIDs": [101, 102],
  "propertyName": "appointmentIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "appointmentIDsNoDataExported": [],
  "appointments": [
    {
      "appointmentID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "appointments"
}
```
