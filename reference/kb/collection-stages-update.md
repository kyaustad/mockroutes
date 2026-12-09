---
title: "Update"
slug: "collection-stages-update"
updated: 2026-10-16T22:29:59Z
published: 2026-10-16T22:29:59Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/collection-stages-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 6. Update

POST
    /api/collectionStage/update

Modifies an existing collection stage record. Only the fields you include in the request body will be updated; omitted fields retain their current values. The update is scoped to stages with `stageType = 'COLLECTION'`.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `stageID` | int | Yes | Primary key of the collection stage to update. |
| `description` | string | No | Updated display label for the collection stage. |
| `sequence` | int | No | Updated sequence number controlling display order. Lower values appear first. |
| `visible` | int | No | Set to `1` to make the stage visible in the UI, or `0` to hide it. |

### Business Rules

- `stageID` is always required. If omitted, a validation error is returned.
- At least one optional field (`description`, `sequence`, or `visible`) should be provided. If no updatable fields are supplied, the request succeeds but no changes are made.
- The update query includes a `stageType = 'COLLECTION'` guard — attempting to update a non-collection stage via this endpoint will have no effect.
- Parameters are validated and sanitized before the update is executed. Only declared parameters (`stageID`, `description`, `sequence`, `visible`) are accepted; unknown parameters are ignored.
- If the database update fails, an exception is thrown with the message *"Unable to update collection stage"*.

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
  "endpoint": "collectionStage",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the stageID of the affected record
  "propertyName": "result"
}}
```
