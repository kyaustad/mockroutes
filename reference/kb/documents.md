---
title: "Documents"
slug: "documents"
updated: 2026-10-16T22:29:09Z
published: 2026-10-16T22:29:09Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/documents"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Documents

FR
    FieldRoutes

# Documents API Reference

Upload, retrieve, update, and delete customer documents and file attachments.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json & multipart/form-data

## 1. Overview

The Documents API manages **customer uploads** — files attached to customer records within FieldRoutes. Documents can include contracts, service agreements, photos, inspection reports, or any other file relevant to a customer or appointment. Each document is stored in Amazon S3 and tracked in the `customerUploads` table.

The endpoint supports two upload methods: traditional **multipart/form-data** file upload via the `create` action, and **Base64-encoded** file submission via the `createEncoded` action for scenarios where multipart upload is not convenient (e.g., server-to-server integrations).

Common use-cases include:

- Uploading signed service agreements or contracts to a customer record after a sale is closed.
- Attaching inspection photos or work-order documentation to a specific appointment.
- Retrieving authenticated S3 download links to display documents in a customer portal or third-party system.
- Controlling document visibility to customers and technicians for field-service workflows.
- Programmatically syncing documents between FieldRoutes and an external document management system.

**Tip**
    Use the `includeDocumentLink` parameter on the `getData` call to receive pre-signed S3 URLs with a 15-day time-to-live, avoiding the need to manage S3 credentials directly.
  **File Size & Format**
    Uploaded files are stored in Amazon S3. Ensure your files comply with your organization's size and format policies. The API does not enforce a file-type whitelist, but excessively large files may time out during upload.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/document/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/document/search HTTP/1.1
Host: mycompany.fieldroutes.com
Content-Type: application/json

{
  "authenticationToken": "YOUR_AUTH_TOKEN",
  "authenticationKey": "YOUR_AUTH_KEY",
  ...
}
```

**Security Note**
    Never expose your API credentials in client-side code or public repositories. Rotate keys immediately if they are compromised.
  

## 3. Data Model

The following fields are returned in full Document records when using `getData` or `search` with `includeData=1`. Documents are stored in the `customerUploads` table and linked to customers and optionally to appointments.

| Field | Type | Description |
| --- | --- | --- |
| `uploadID` | int | Unique primary key identifying this document upload. |
| `officeID` | int | The FieldRoutes office that owns this document record. This is the owning office; it is not used as a deleted-customer or global marker. |
| `customerID` | int | The customer this document is associated with. |
| `dateAdded` | datetime | Timestamp when the document was originally uploaded. |
| `addedBy` | int | Employee ID of the user who uploaded this document. |
| `description` | string | Human-readable description or label for this document. |
| `showCustomer` | int | `1` if this document is visible to the customer (e.g., via the customer portal). `0` otherwise. |
| `showTech` | int | `1` if this document is visible to technicians through the mobile app. `0` otherwise. |
| `appointmentID` | int | The appointment this document relates to. `0` if the document is not linked to a specific appointment. |
| `prefix` | int | Origination database prefix, used internally for S3 bucket path resolution. |
| `dateUpdated` | datetime | Timestamp of the last modification to this document record. |
| `documentLink` | string | Pre-signed S3 URL for downloading the document file. **Only returned when `includeDocumentLink=1`** is passed to `getData`. The link has a 15-day TTL. |

**Internal Fields Excluded**
    The fields `namingMethod`, `fileLocation`, and `bucket` are used internally for S3 file resolution and are stripped from API responses automatically. You do not need to handle these fields.
  

## 10. Error Handling

All error responses share a consistent envelope:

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

Business-logic rejections may return HTTP `200` with `success: false` and a `message` field. Always check the `success` flag, not only the HTTP status code.

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access the Documents endpoint. |
| `400` | A required parameter is missing or has an invalid value (e.g., missing `customerID`, missing `uploadFile`, non-numeric ID). |
| `404` | No document found for the supplied `uploadID`. |
| `500` | Internal server error — contact FieldRoutes support. |

### Common Validation Errors

| Condition | Message |
| --- | --- |
| Invalid Base64 in `createEncoded` | "Could not decode Base64 File." |
| Missing required parameter | "Missing required parameter: *<parameterName>*" |
| No file uploaded in `create` | "No file was uploaded." |
| Document not found for given customer | "Record not found." |

## 11. Full Examples

### Example 1: Search Documents for a Customer

```
## Request
POST /api/document/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerID": 500
}

## Response
{
  "params": { /* echoed request parameters */ },
  "tokenUsage": { "requestsReadToday": "1", ... },
  "tokenLimits": {
    "limitReadRequestsPerMinute": 60,
    "limitReadRequestsPerDay": 3000,
    "limitWriteRequestsPerMinute": 60,
    "limitWriteRequestsPerDay": 3000
  },
  "requestAction": "search",
  "endpoint": "document",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "documentIDs": [101, 102],
  "propertyName": "documentIDs"
}}
```

### Example 2: Get Document with Download Link

```
## Request
POST /api/document/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "includeDocumentLink": 1,
  "uploadIDs": [101]
}

## Response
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
  "endpoint": "document",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "documents": [
    {
      "uploadID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "documents"
}}
```

### Example 3: Upload a Document via Multipart Form

```
## Request
POST /api/document/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: multipart/form-data; boundary=----FormBoundary

------FormBoundary
Content-Disposition: form-data; name="customerID"

500
------FormBoundary
Content-Disposition: form-data; name="description"

Signed Service Agreement - Q2 2026
------FormBoundary
Content-Disposition: form-data; name="showCustomer"

1
------FormBoundary
Content-Disposition: form-data; name="showTech"

1
------FormBoundary
Content-Disposition: form-data; name="appointmentID"

7890
------FormBoundary
Content-Disposition: form-data; name="uploadFile"; filename="agreement.pdf"
Content-Type: application/pdf

<binary file data>
------FormBoundary--

## Response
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

### Example 4: Upload a Base64-Encoded Document

```
## Request
POST /api/document/createEncoded HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerID": 500,
  "description": "Inspection Report",
  "filename": "inspection-report.pdf",
  "encodedFile": "JVBERi0xLjQKMS...",
  "showCustomer": 1,
  "showTech": 1,
  "appointmentID": 7890
}

## Response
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

### Example 5: Update Document Visibility

```
## Request
POST /api/document/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "uploadID": 101,
  "showCustomer": 0,
  "showTech": 1,
  "description": "Updated Agreement Description"
}

## Response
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

### Example 6: Delete a Document

```
## Request
POST /api/document/delete HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerID": 500,
  "uploadID": 101
}

## Response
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

### Example 7: Search by Appointment and Form Template

```
## Request — find all WDI reports for a specific appointment
POST /api/document/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "appointmentID": 7890,
  "formTemplateID": 15,
  "includeData": 1
}

## Response
{
  "params": { /* echoed request parameters */ },
  "tokenUsage": { "requestsReadToday": "1", ... },
  "tokenLimits": {
    "limitReadRequestsPerMinute": 60,
    "limitReadRequestsPerDay": 3000,
    "limitWriteRequestsPerMinute": 60,
    "limitWriteRequestsPerDay": 3000
  },
  "requestAction": "search",
  "endpoint": "document",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "documentIDs": [101, 102],
  "propertyName": "documentIDs"
}}
```
