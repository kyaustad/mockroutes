---
title: "Search / List"
slug: "service-plans-search-list"
updated: 2026-10-16T22:30:12Z
published: 2026-10-16T22:30:12Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/service-plans-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/servicePlan/search

Returns a list of service plan subscription IDs (and optionally full records) matching the supplied filters. All filters are combined with AND logic. Only subscriptions with `templateType = 'SERVICE_PLAN_TYPE'` and `parentID = 0` (parent plans, not rounds) are returned.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `officeIDs` | int \| int[] | No | Filter by office ID(s). Defaults to the offices associated with your API credentials. |
| `active` | int \| int[] | No | Filter by status. `0` = frozen, `1` = active, `-3` = lead. **Default: (0, 1)**. |
| `customerIDs` | int \| int[] | No | Filter by customer ID(s). |
| `subscriptionIDs` | int \| int[] | No | Filter by specific subscription ID(s). |
| `soldBy` | int \| int[] | No | Filter by the employee credited for the sale. |
| `preferredTech` | int \| int[] | No | Filter by preferred technician employee ID. |
| `dateAdded` | date | No | Filter by date created/sold. |
| `dateAddedStart` | date | No | Filter plans added on or after this date. |
| `dateAddedEnd` | date | No | Filter plans added on or before this date. |
| `dateCancelled` | date | No | Filter by cancellation date. |
| `dateUpdated` | date | No | Filter by last update date. |
| `dateUpdatedStart` | date | No | Filter plans updated on or after this date. |
| `dateUpdatedEnd` | date | No | Filter plans updated on or before this date. |
| `serviceType` | int \| int[] | No | Filter by service type ID. |
| `serviceID` | int \| int[] | No | Alias for `serviceType`. |
| `frequency` | int \| int[] | No | Filter by service scheduling frequency. |
| `dueDate` | date | No | Filter by next service due date. |
| `lastCompleted` | datetime | No | Filter by last completed service date. |
| `contractIDs` | int \| int[] | No | Filter by contract ID. |
| `sourceID` | int \| int[] | No | Filter by subscription source ID. |
| `subSourceID` | int \| int[] | No | Filter by subscription sub-source ID. |
| `nextService` | date | No | Filter by the date the next service is due. |
| `regionID` | int \| int[] | No | Filter by region ID. |
| `nextBillingDate` | date | No | Filter by next billing date. |
| `parentID` | int | No | Filter by parent subscription ID (internally forced to `0` for service plans). |
| `templateType` | string | No | Filter by template type (internally forced to `'SERVICE_PLAN_TYPE'`). |
| `lastAppointment` | date | No | Filter by last appointment date. |
| `onHold` | int | No | Filter by on-hold status. `1` = on hold. |
| `sentriconConnected` | int | No | `1` if the subscription is connected to Sentricon. |
| `sentriconSiteID` | string | No | Sentricon site ID. |
| `cycleStartDate` | date | No | **Service Plan filter.** Date the first service round for this plan starts. |
| `cycleEndDate` | date | No | **Service Plan filter.** Date the last service round for this plan ends. |
| `cycleAnnualValue` | float | No | **Service Plan filter.** The annual value for the current cycle. |
| `leadStageID` | int \| int[] | No | Filter by lead stage ID. |
| `leadAssignedTo` | int \| int[] | No | Filter by employee the lead is assigned to. |
| `leadAddedBy` | int \| int[] | No | Filter by employee who added the lead. |
| `leadDateAdded` | date | No | Filter by date the lead was added. |
| `leadDateClosed` | date | No | Filter by date the lead was closed. |
| `leadDateAssigned` | date | No | Filter by date the lead was assigned. |
| `leadUpdated` | date | No | Filter by date the lead was last updated. |
| `leadSourceID` | int \| int[] | No | Filter by lead source ID. |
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
  "endpoint": "servicePlan",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "servicePlanIDs": [101, 102],
  "propertyName": "servicePlanIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "servicePlanIDsNoDataExported": [],
  "servicePlans": [
    {
      "subscriptionID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "servicePlans"
}
```

**Result Limit**
    The search endpoint returns a maximum of 50,000 subscription IDs per request.
