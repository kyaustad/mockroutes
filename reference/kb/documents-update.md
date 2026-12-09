---
title: "Update"
slug: "documents-update"
updated: 2026-10-16T22:30:03Z
published: 2026-10-16T22:30:03Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/documents-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 8. Update

POST
    /api/document/update

Updates the metadata attributes of an existing customer document. This endpoint modifies the document record (description, visibility flags, appointment association) but does **not** replace the uploaded file itself. To replace a file, delete the existing document and create a new one.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `uploadID` | int | Yes | The ID of the document upload to update. |
| `customerID` | int | No | Reassign the document to a different customer. Use with caution. |
| `description` | string | No | Updated description or label for this document. |
| `appointmentID` | int | No | Link or re-link the document to a different appointment. Pass `0` to unlink from any appointment. |
| `showCustomer` | bool | No | Update customer visibility. `1` = visible to the customer, `0` = hidden. |
| `showTech` | bool | No | Update technician visibility. `1` = visible in mobile app, `0` = hidden. |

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
  "endpoint": "document",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the uploadID of the affected record
  "propertyName": "result"
}}
```
