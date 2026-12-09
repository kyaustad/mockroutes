---
title: "Get Data"
slug: "routes-get-data"
updated: 2026-10-16T22:30:10Z
published: 2026-10-16T22:30:10Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/routes-get-data"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get Data

## 5. Get Data

POST
    /api/route/get

Retrieves full route records by their IDs. This endpoint supports additional non-standard filters for **latitude** and **longitude**, which are used to calculate the `averageDistance` field in the response. If these parameters are not specified, the office's configured latitude and longitude are used as the reference point.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `routeIDs` | int\|array | Yes | One or more route IDs to retrieve. Accepts a single integer or an array of integers. |
| `latitude` | number | No | Latitude for distance calculations. If not specified, the office's configured latitude is used. Affects the `averageDistance` field in the response. |
| `longitude` | number | No | Longitude for distance calculations. If not specified, the office's configured longitude is used. Affects the `averageDistance` field in the response. |
| `maxDistance` | int | No | Maximum number of miles from the route's average customer location to the reference point. Routes exceeding this distance are excluded from the response. Useful for proximity filtering. |
| `dataLink` | bool | No | If `1`, merges linked data from related endpoints into the response. |

**Distance Calculation**
    The `averageDistance` field uses the **Haversine formula** (great-circle distance) to compute miles between the reference latitude/longitude and the average position of customers scheduled on the route. This enables proximity-based route selection for scheduling.
  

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
  "endpoint": "route",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the routeID of the affected record
  "propertyName": "result"
}}
```
