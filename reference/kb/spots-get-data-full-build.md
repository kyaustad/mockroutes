---
title: "Get Data (Full Build)"
slug: "spots-get-data-full-build"
updated: 2026-10-16T22:30:12Z
published: 2026-10-16T22:30:12Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/spots-get-data-full-build"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get Data (Full Build)

## 5. Get Data (Full Build)

POST
    /api/spot/get

Retrieves detailed spot records by ID. This endpoint **builds the route groups** to compute floating appointment positions, distance metrics, and availability. It resolves the spot's group and office, then constructs a full route model with appointments assigned to their computed positions.

**Processing Intensive**
    This action may take significant time for large route groups. For lightweight use cases, pass `skipBuild=1` (which returns the same result as [getSimple](/apidocs/spots-get-data-full-build#getSimple)) or call getSimple directly.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `spotIDs` | array<int> | Yes | Array of spot IDs to retrieve. Spot IDs with value `0` are automatically excluded. |
| `latitude` | number | No | Latitude for distance calculations. If not specified, the office latitude is used. |
| `longitude` | number | No | Longitude for distance calculations. If not specified, the office longitude is used. |
| `maxDistance` | int | No | Maximum number of miles from the reference point. Spots beyond this distance are excluded from results. |
| `ignoreInitialDriveTime` | int | No | If `1`, the start and end of the route are ignored for `distanceToClosest` and `maxDistance` calculations once the route has at least one appointment. Beneficial when technicians drive a long distance to their first appointment and then service locally. |
| `open` | int | No | Set as `1` to return only open (unoccupied, unblocked) spots. `0` for occupied/blocked only. Allowed values: `0`, `1`. |
| `skipBuild` | int | No | If `1`, bypasses full route building and delegates to [getSimple](/apidocs/spots-get-data-full-build#getSimple). Allowed values: `0`, `1`. |

### Business Rules

- The system groups requested spots by office. For each office, it logs in as the API system user and builds the route groups to compute accurate spot positions.
- Distance calculations use the Haversine formula (great-circle distance in miles). The reference coordinates default to the office location unless `latitude`/`longitude` are provided.
- Results are sorted by `distanceToClosest` ascending — closest spots appear first.
- The `open` filter is applied after route building, in PHP rather than SQL, so all spots are built before filtering.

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
  "endpoint": "spot",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the spotID of the affected record
  "propertyName": "result"
}}
```
