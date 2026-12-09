---
title: "Get"
slug: "on-my-way-notifications-get"
updated: 2026-10-16T22:30:08Z
published: 2026-10-16T22:30:08Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/on-my-way-notifications-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/onMyWayNotification/get

Retrieves a single On My Way Notification record by its ID.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `onMyWayNotificationID` | int | Yes | The ID of the notification record to retrieve. |

### Response

Returns a single record object (same shape as an entry in the `data` block of `/search`).
