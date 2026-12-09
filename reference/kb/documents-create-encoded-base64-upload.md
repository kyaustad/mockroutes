---
title: "Create Encoded (Base64 Upload)"
slug: "documents-create-encoded-base64-upload"
updated: 2026-10-16T22:30:03Z
published: 2026-10-16T22:30:03Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/documents-create-encoded-base64-upload"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create Encoded (Base64 Upload)

## 7. Create Encoded (Base64 Upload)

POST
    /api/document/createEncoded

Uploads a new document using a **Base64-encoded** file representation submitted through standard POST parameters. This is an alternative to the multipart `create` endpoint, designed for server-to-server integrations where multipart encoding is not convenient.

**When to Use**
    Use `createEncoded` when your integration platform does not easily support multipart/form-data uploads, or when the file is already available as a Base64 string (e.g., from a document-generation service or email attachment processing).
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `customerID` | int | Yes | The customer ID this document belongs to. |
| `description` | string | Yes | A human-readable description or label for this document. |
| `encodedFile` | string | Yes | The full Base64 representation of the file. The server will decode and validate this value. If decoding fails, an error is returned. |
| `filename` | string | Yes | The desired filename for the uploaded document, including file extension (e.g., `contract.pdf`). **Only alphanumeric characters and dots are retained** — all other characters are stripped for security. |
| `appointmentID` | int | No | The appointment this document relates to. Defaults to `0`. |
| `showCustomer` | bool | No | If `1`, the document will be visible to the customer. Defaults to `0`. |
| `showTech` | bool | No | If `1`, the document will be visible to technicians. Defaults to `0`. |

**Base64 Validation**
    The `encodedFile` value must be a valid Base64 string. If the server cannot decode the value, the request will fail with the error: *"Could not decode Base64 File."*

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
  "requestAction": "createEncoded",
  "endpoint": "document",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the uploadID of the affected record
  "propertyName": "result"
}}
```
