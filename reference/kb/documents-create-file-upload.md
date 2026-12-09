---
title: "Create (File Upload)"
slug: "documents-create-file-upload"
updated: 2026-10-16T22:30:03Z
published: 2026-10-16T22:30:03Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/documents-create-file-upload"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create (File Upload)

## 6. Create (File Upload)

POST
    /api/document/create

Uploads a new document file to a customer record. The file must be submitted as **multipart/form-data** with the file field named `uploadFile`. Returns the `uploadID` of the newly created document.

**Content-Type Requirement**
    This endpoint requires `multipart/form-data` encoding, not `application/json`. Ensure your HTTP client is configured to send the file as a multipart upload with the parameter name `uploadFile`.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `uploadFile` | file | Yes | The file to upload. Must be submitted as a multipart form field named `uploadFile`. |
| `customerID` | int | Yes | The customer ID this document belongs to. The document will be associated with this customer record. |
| `description` | string | Yes | A human-readable description or label for this document (e.g., "Annual Service Agreement", "Inspection Photo"). Defaults to empty string if not provided. |
| `appointmentID` | int | No | The appointment this document relates to. Defaults to `0` (not linked to any appointment). Use this to attach photos or reports to a specific service visit. |
| `showCustomer` | bool | No | If set to `1`, this document will be accessible to the customer through the customer portal. Defaults to `0` (not visible). |
| `showTech` | bool | No | If set to `1`, this document will be accessible to technicians servicing this customer through the mobile app. Defaults to `0` (not visible). |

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
  "requestAction": "create",
  "endpoint": "document",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the uploadID of the affected record
  "propertyName": "result"
}}
```
