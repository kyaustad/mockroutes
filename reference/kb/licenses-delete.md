---
title: "Delete"
slug: "licenses-delete"
updated: 2026-10-16T22:30:06Z
published: 2026-10-16T22:30:06Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/licenses-delete"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Delete

## 8. Delete

POST
    /api/license/delete

Permanently removes one or more license records. Accepts an array of license IDs to support bulk deletion in a single request.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `licenseIDs` | array<int> | Yes | An array of one or more license primary keys to delete. |

**Irreversible**
    Delete operations cannot be undone. All state and skill associations tied to the deleted licenses will also be removed. Verify the target records before calling this endpoint.
  

### Response

Returns an array of results, one per `licenseID` submitted, indicating the success or failure of each individual deletion.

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
  "requestAction": "delete",
  "endpoint": "license",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```
