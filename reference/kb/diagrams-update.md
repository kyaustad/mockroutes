---
title: "Update"
slug: "diagrams-update"
updated: 2026-10-16T22:30:03Z
published: 2026-10-16T22:30:03Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/diagrams-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 6. Update

POST
    /api/diagram/update

Updates the property estimation statistics associated with a diagram. This endpoint modifies the `propertyEstimationStats` record linked to the diagram, allowing you to change the measurement value and/or the unit of measurement.

**Ownership Validation**
    Before updating, the API verifies that the diagram belongs to a customer within the offices authorized for your API credentials. If the diagram does not belong to one of your offices, the request is rejected with an error.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `diagramID` | int | Yes | The ID of the diagram whose property estimation stats should be updated. |
| `measurement` | int | No | The new measurement value. Represents square footage, linear footage, or quantity depending on the `measurementUnit`. For example, `2400` for 2,400 square feet. |
| `measurementUnit` | string | No | The unit of measurement. Allowed values: - `SF` — Square Footage (area-based measurement for lawn care, fumigation, etc.) - `LF` — Linear Footage (perimeter-based measurement for barrier treatments, fencing, etc.) - `QTY` — Quantity (count-based measurement for bait stations, traps, etc.) Stored internally as `categoryType` in the `propertyEstimationStats` table. |

### Business Rules

- At least one of `measurement` or `measurementUnit` should be provided alongside the required `diagramID`.
- The `diagramID` must reference an existing diagram that belongs to a customer in one of your authorized offices.
- Only the `measurement` and `measurementUnit` (stored as `categoryType`) columns are updatable through this endpoint. Other diagram fields (description, diagramObject, etc.) are not modifiable via the API.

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
  "requestAction": "update",
  "endpoint": "diagram",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the diagramID of the affected record
  "propertyName": "result"
}}
```
