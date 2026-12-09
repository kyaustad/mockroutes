---
title: "On My Way Notifications"
slug: "on-my-way-notifications"
updated: 2026-10-16T22:29:26Z
published: 2026-10-16T22:29:26Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/on-my-way-notifications"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# On My Way Notifications

FR
    FieldRoutes

# On My Way Notifications API Reference

Retrieve "On My Way" notification records sent to customers when a technician is en route to an appointment.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The **On My Way Notifications** endpoint provides read-only access to notification records generated when a field technician triggers an "On My Way" alert for an upcoming appointment. Each record includes routing data such as estimated travel duration, ETA, and the encoded route polyline.

Common use-cases include:

- Tracking real-time ETA updates for customer-facing appointment status pages.
- Analyzing average travel times per employee to optimize route scheduling.
- Auditing notification history for a specific customer or appointment.

**Tip**
    This is a read-only endpoint. Only `search` and `getData` methods are available. The `esriDuration` and `osrmDuration` fields provide travel time estimates from two different routing engines, allowing you to compare or choose the most accurate one for your use case.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/onMyWayNotification/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/onMyWayNotification/search HTTP/1.1
Host: mycompany.fieldroutes.com
Content-Type: application/json

{
  "authenticationToken": "YOUR_AUTH_TOKEN",
  "authenticationKey": "YOUR_AUTH_KEY",
  ...
}
```

**Security Note**
    Never expose your API credentials in client-side code or public repositories. Rotate keys immediately if they are compromised.
  

## 3. Data Model

The following fields are returned in full On My Way Notification records.

| Field | Type | Description |
| --- | --- | --- |
| `onMyWayNotificationID` | int | Unique primary key for the notification record. |
| `appointmentID` | int | Foreign key referencing the appointment this notification is for. |
| `employeeID` | int | Foreign key referencing the employee (technician) who triggered the notification. |
| `customerID` | int | Foreign key referencing the customer who received the notification. |
| `esriDuration` | double | Estimated travel duration in minutes from the ESRI routing engine. |
| `osrmDuration` | double | Estimated travel duration in minutes from the OSRM routing engine. |
| `eta` | string | Estimated time of arrival as a formatted string. |
| `etaUpdated` | datetime | Timestamp when the ETA was last recalculated. |
| `routePolyline` | string | Encoded polyline representing the technician's route to the customer. |
| `routeFinishedTime` | datetime | Timestamp when the technician arrived (route completed). Null if still in transit. |
| `dateCreated` | datetime | Timestamp when the notification was created. |
| `dateUpdated` | datetime | Timestamp when the notification was last updated. |

## 6. Error Handling

All error responses share a consistent envelope:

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
  "requestAction": "get",
  "endpoint": "onMyWayNotification",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "onMyWayNotificationIDs": [101, 102],
  "propertyName": "onMyWayNotificationIDs"
}}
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
}}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value. |
| `404` | Record not found for the supplied identifier. |
| `500` | Internal server error — contact FieldRoutes support. |

## 7. Full Examples

### Example 1: Search notifications by customer with full data

```
## Request
POST /api/onMyWayNotification/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "customerID": 1234,
  "includeData": 1
}

## Response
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
}}
```

### Example 2: Get a single notification by ID

```
## Request
POST /api/onMyWayNotification/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "onMyWayNotificationID": 501
}

## Response
{
  "params": { /* echoed request parameters */ },
  "tokenUsage": { "requestsReadToday": "1", ... },
  "tokenLimits": {
    "limitReadRequestsPerMinute": 60,
    "limitReadRequestsPerDay": 3000,
    "limitWriteRequestsPerMinute": 60,
    "limitWriteRequestsPerDay": 3000
  },
  "requestAction": "get",
  "endpoint": "onMyWayNotification",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "onMyWayNotifications": [
    {
      "onMyWayNotificationID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "onMyWayNotifications"
}}
```

### Example 3: Search notifications by employee and date range

```
## Request
POST /api/onMyWayNotification/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "employeeID": 42,
  "dateCreated": "2025-06-01",
  "dateCreated": "2025-06-30"
}

## Response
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
}}
```

### Example 4: Search notifications by appointment ID

```
## Request
POST /api/onMyWayNotification/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "appointmentID": 8890,
  "includeData": 1
}

## Response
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
}}
```
