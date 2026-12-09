---
title: "Delete"
slug: "documents-delete"
updated: 2026-10-16T22:30:03Z
published: 2026-10-16T22:30:03Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/documents-delete"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Delete

## 9. Delete

POST
    /api/document/delete

Permanently removes a customer document. Both the database record and the associated file in S3 storage are deleted.

**Irreversible**
    Delete operations cannot be undone. The file will be permanently removed from storage. Verify the target document before calling this endpoint.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `customerID` | int | Yes | The customer ID that owns the document. Required for authorization verification — the document must belong to this customer. |
| `uploadID` | int | Yes | The upload ID of the document to delete. |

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
  "requestAction": "delete",
  "endpoint": "document",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```
