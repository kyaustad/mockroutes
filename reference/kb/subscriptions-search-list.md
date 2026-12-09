---
title: "Search / List"
slug: "subscriptions-search-list"
updated: 2026-10-16T22:30:12Z
published: 2026-10-16T22:30:12Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/subscriptions-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/subscription/search

Returns a list of subscription IDs (and optionally full records) matching the supplied filters. All filters are combined with AND logic. Results are limited to 50,000 IDs.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `officeIDs` | int[] | No | Filter by one or more office IDs. |
| `active` | int[] | No | Filter by subscription status. Default: `[0, 1]`. Values: `0` = Frozen, `1` = Active, `-3` = Lead. |
| `customerIDs` | int[] | No | Filter by the customer who owns the subscription. |
| `subscriptionIDs` | int[] | No | Filter by specific subscription IDs. |
| `soldBy` | int[] | No | Filter by the employee credited for the sale. Used for commissions and sales reporting. |
| `preferredTech` | int[] | No | Filter by the customer's preferred technician (employee ID). |
| `dateAdded` | date | No | Filter by the date the subscription was created/sold. |
| `dateAddedStart` | date | No | Filter subscriptions added on or after this date (inclusive). |
| `dateAddedEnd` | date | No | Filter subscriptions added on or before this date (inclusive). |
| `dateCancelled` | date | No | Filter by the cancellation date. |
| `dateUpdated` | date | No | Filter by the last modification date. |
| `dateUpdatedStart` | date | No | Filter subscriptions updated on or after this date (inclusive). |
| `dateUpdatedEnd` | date | No | Filter subscriptions updated on or before this date (inclusive). |
| `serviceType` | int[] | No | Filter by the recurring service type ID. |
| `serviceID` | int[] | No | Alias for `serviceType`. Filter by service type ID. |
| `frequency` | int[] | No | Filter by service frequency. Accepted values: `-3` = Custom Schedule, `-1` = As Needed, `0` = One Time. Positive values = days between services (e.g., `30` = monthly, `90` = quarterly). |
| `dueDate` | date | No | Filter by when the next service is due. |
| `lastCompleted` | datetime | No | Filter by the date the last service was completed. |
| `contractIDs` | int[] | No | Filter by the contract ID signed for the subscription. |
| `sourceID` | int[] | No | Filter by the subscription source ID. |
| `subSourceID` | int[] | No | Filter by the subscription sub-source ID. |
| `nextService` | date | No | Filter by the next service due date. |
| `regionID` | int[] | No | Filter by the subscription's region. |
| `lastRegularServiceDate` | date | No | Filter by the date of the last regular (matching service type) appointment. |
| `lastRegularServiceStatus` | int[] | No | Filter by the status of the last regular service appointment. Accepted values: `-2` (Rescheduled), `-1` (Cancelled), `0` (Pending), `1` (Completed), `2` (No Show). |
| `sentriconConnected` | int | No | Filter by Sentricon connection status. `1` = connected. |
| `sentriconSiteID` | string | No | Filter by Sentricon site ID. |
| `nextBillingDate` | date | No | Filter by the next billing date. |
| `parentID` | int[] | No | Filter by parent subscription ID (for service rounds within a plan). |
| `templateType` | string | No | Filter by the service type's template type. Accepted values: `SERVICE_TYPE`, `SERVICE_PLAN_TYPE`, `SERVICE_ROUND_TYPE`. |
| `lastAppointment` | date | No | Filter by last appointment date. |
| `onHold` | int | No | Filter by hold status. `1` = on hold. |
| `autoSchedule` | int | No | Filter by auto-schedule setting. `-1` = Due Date Method, `0` = No auto-schedule, `1` = Next appointment, `&gt;1` = Next X appointments. |
| `includeData` | bool | No | If `1`, return full records in addition to IDs. **Data is limited to 1,000 records per request.** |

### Lead-Specific Filters

The following filters apply to the associated lead record and are useful when searching for subscriptions that are (or were) in lead status.

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `leadDateClosed` | date | No | Filter by the date the lead was closed. |
| `leadDateAssigned` | date | No | Filter by the date the lead was assigned to an employee. |
| `leadStageID` | int[] | No | Filter by the lead's pipeline stage ID. |
| `leadAssignedTo` | int[] | No | Filter by the employee the lead is assigned to. |
| `leadAddedBy` | int[] | No | Filter by the employee who created the lead. |
| `leadDateAdded` | date | No | Filter by the date the lead was created. |
| `leadUpdated` | date | No | Filter by the date the lead was last updated. |
| `leadSourceID` | int[] | No | Filter by the lead's source ID. |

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
  "endpoint": "subscription",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "subscriptionIDs": [101, 102],
  "propertyName": "subscriptionIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "subscriptionIDsNoDataExported": [],
  "subscriptions": [
    {
      "subscriptionID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "subscriptions"
}
```
