---
title: "Reserve"
slug: "spots-reserve"
updated: 2026-10-16T22:30:12Z
published: 2026-10-16T22:30:12Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/spots-reserve"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Reserve

## 7. Reserve

POST
    /api/spot/reserve

Temporarily reserves a spot for a specified duration, preventing other API users from scheduling into it. Returns an encrypted token that grants the bearer access to schedule to the reserved spot. This is the first step in a two-phase booking flow: reserve the spot, then create the appointment.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `spotID` | int | Conditional | A single spot ID to reserve. Either `spotID` or `spotOptions` must be provided. If both are given, `spotID` is appended to the `spotOptions` array. |
| `spotOptions` | array<int> | Conditional | Array of candidate spot IDs. The **first available** (unreserved) spot in this set will be reserved. Use this to provide fallback options. |
| `duration` | int | Yes | Duration of the reservation lock in **minutes**. Must result in at least 1 second when converted (i.e., must be > 0). |

### Business Rules

- The system validates that requested spots belong to offices accessible by the API key.
- Only the first available (unreserved) spot from the provided options is reserved.
- If all provided spot options are already reserved, an error is thrown: *"All spotID options are reserved!"*
- The reservation expires at the current server time plus the `duration` (in minutes).
- The returned `token` is an encrypted JSON payload containing the database, expiry timestamp, and spotID. This token is used when creating the appointment to prove the reservation.

**Reservation Expiry**
    Reservations are time-limited. If the booking is not completed before the reservation expires, the spot becomes available to other callers. Plan your `duration` to cover the expected booking completion time with some margin.
  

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
  "requestAction": "reserve",
  "endpoint": "spot",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the spotID of the affected record
  "propertyName": "result"
}}
```
