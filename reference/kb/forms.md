---
title: "Forms"
slug: "forms"
updated: 2026-10-16T22:29:13Z
published: 2026-10-16T22:29:13Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/forms"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Forms

FR
    FieldRoutes

# Forms API Reference

Retrieve and search customer forms and documents, including signed agreements, completed work orders, and document download links.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Forms API provides read-only access to customer forms and documents stored in the FieldRoutes platform. Forms are created from templates and can represent contracts, service agreements, inspection reports, and other document types. Each form is linked to a customer, and optionally to a specific unit and employee.

Common use-cases include:

- Retrieving all signed forms for a customer to display in a customer portal.
- Downloading completed PDF documents via the `includeDocumentLink` parameter for archival or integration purposes.
- Filtering forms by template ID to find all instances of a specific document type across customers.

**Tip**
    Use the `includeDocumentLink=1` parameter on the `getData` call to receive a pre-signed AWS S3 URL for completed/legacy documents. The link has a 15-day time-to-live (TTL).
  **Deleted Customers**
    Records returned by this endpoint are scoped to their parent customer. When a customer is deleted, FieldRoutes negates the customer's `officeID` (for example, office `5` becomes `-5`), so records belonging to deleted customers are excluded from normal office-scoped queries.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/form/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/form/search HTTP/1.1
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

The following fields are returned in full Form records.

| Field | Type | Description |
| --- | --- | --- |
| `formID` | int | Alias of `contractID`. Unique identifier for the form. |
| `contractID` | int | Primary key of the form record. |
| `customerID` | int | ID of the customer this form belongs to. |
| `dateSigned` | date | The date the form was signed. |
| `dateAdded` | date | The date the form was added to the system. |
| `unitID` | int | The unit ID associated with the form (for multi-unit properties). |
| `employeeID` | int | ID of the employee who created the form. |
| `documentState` | string | State of the document: `WIP` (work in progress), `COMPLETED`, or `LEGACY`. |
| `formTemplateID` | int | ID of the template this form was created from. |
| `formDescription` | string | Description of the template the form was created from. |
| `documentLink` | string | Pre-signed AWS S3 URL to download the PDF. Only present when `includeDocumentLink=1` is passed and the document state is `COMPLETED` or `LEGACY`. URL has a 15-day TTL. |

## 6. Error Handling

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
  "requestAction": "get",
  "endpoint": "form",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "formIDs": [101, 102],
  "propertyName": "formIDs"
}}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "formIDsNoDataExported": [],
  "forms": [
    {
      "contractID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "forms"
}}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value. |
| `404` | No form record found for the supplied identifier. |
| `500` | Internal server error — contact FieldRoutes support. |

## 7. Full Examples

### Example 1: Search Forms by Customer

```
## Request
POST /api/form/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "customerID": "2050",
  "includeData": "1"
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
  "endpoint": "form",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "formIDs": [101, 102],
  "propertyName": "formIDs"
}}
```

### Example 2: Get Form with Document Link

```
## Request — Retrieve a form with its PDF download link
POST /api/form/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "contractIDs": "301",
  "includeDocumentLink": "1"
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
  "endpoint": "form",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "forms": [
    {
      "contractID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "forms"
}}
```

### Example 3: Search Forms by Template and Date Range

```
## Request — Find all forms created from template 5 signed in March 2026
POST /api/form/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "formTemplateID": "5",
  "dateSigned": "2026-03-01"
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
  "endpoint": "form",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "formIDs": [101, 102],
  "propertyName": "formIDs"
}}
```
