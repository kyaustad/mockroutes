---
title: "Get"
slug: "offices-get"
updated: 2026-10-16T22:30:08Z
published: 2026-10-16T22:30:08Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/offices-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/office/get

Retrieves one or more full office records by ID. The response includes all fields from the data model: office identity, physical and invoice addresses, contact details, time zone, caution statements, and geographic coordinates.

Data is sourced from the `offices` table joined with the `preferences` table, so each record combines core office data with its configuration preferences. Only offices with `officeID &gt; 0` are returned.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `officeID` | int | Yes | The ID of the office to retrieve. Must be a valid office ID greater than `0`. |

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
  "requestAction": "get",
  "endpoint": "office",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "offices": [
    {
      "officeID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "offices"
}}
```
