---
title: "Contracts"
slug: "contracts"
updated: 2026-10-16T22:28:58Z
published: 2026-10-16T22:28:58Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/contracts"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Contracts

FR
    FieldRoutes

# Contracts API Reference

Search, retrieve, create, update, and delete customer contract documents and signed agreements.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json (or multipart/form-data for file uploads)

## 1. Overview

The Contracts API manages **customer contract documents** — the legally binding agreements tied to service subscriptions. Contracts can be generated unsigned for customer review and e-signature, or uploaded pre-signed as PDF files. Each contract is linked to a specific subscription and customer, and its document is stored securely on Amazon S3.

A contract goes through a defined lifecycle: it is created in a `WIP` (work-in-progress) state when unsigned, and transitions to `COMPLETED` once the customer signs or a signed PDF is uploaded. Legacy contracts imported from older systems carry the `LEGACY` state.

Common use-cases include:

- Generating a new agreement for a subscription and emailing the customer a magic link to sign it online.
- Uploading a pre-signed contract PDF captured by a field technician on-site.
- Retrieving all contracts for a customer to display in a customer portal or CRM integration.
- Updating contract details such as description, subscription linkage, or uploading a replacement signed document.
- Deleting a contract that was created in error, removing both the database record and the S3 file.

**Tip**
    When creating an unsigned contract, the API returns a **Magic URL** that logs the customer into the PestPortals signing interface. You can email this link to the customer using the `emailCustomer` parameter, or deliver it through your own notification system.
  **File Upload Formats**
    Signed contracts can be uploaded in two ways: as a `base64EncodedFile` string parameter, or as a `multipart/form-data` file upload with the parameter name `uploadFile`. Both methods require `dateSigned` to be provided.
  **Deleted Customers**
    Records returned by this endpoint are scoped to their parent customer. When a customer is deleted, FieldRoutes negates the customer's `officeID` (for example, office `5` becomes `-5`), so records belonging to deleted customers are excluded from normal office-scoped queries.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/contract/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/contract/search HTTP/1.1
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

The following fields are returned in full Contract records retrieved via the `/search` (with `includeData=1`) and `/getData` endpoints. Some internal fields (`namingMethod`, `fileLocation`, `bucket`) are stripped from the API response automatically.

| Field | Type | Description |
| --- | --- | --- |
| `contractID` | int | Unique primary key identifying the contract. |
| `contractIDs` | int | Duplicate of `contractID` under a pluralized name. Both fields hold the same single value — a quirk of how this endpoint's response columns are aliased, not an array. |
| `customerIDs` | int | Foreign key to the customer who owns this contract. Despite the plural name, this holds a single `customerID` value per record, not an array. |
| `subscriptionIDs` | int | Foreign key to the subscription this contract is associated with. Despite the plural name, this holds a single `subscriptionID` value per record, not an array. |
| `description` | string | Human-readable description of the contract. |
| `documentState` | enum | Current state of the document: `WIP` (unsigned, awaiting signature), `COMPLETED` (signed), or `LEGACY` (imported). |
| `dateSigned` | date | The date the contract was signed. `0000-00-00` if not yet signed. |
| `dateAdded` | datetime | Timestamp when the contract record was created. |
| `dateUpdated` | datetime | Timestamp of the last modification to the contract. |
| `documentLink` | string | Pre-signed S3 URL to the contract PDF. Only included when `includeDocumentLink=1` is passed and the document state is `COMPLETED` or `LEGACY`. The link has a **15-day TTL**. Returns `null` for unsigned contracts. |

**Document Link TTL**
    The `documentLink` URL is an authenticated Amazon S3 link valid for 15 days (1,296,000 seconds). After expiry, request a fresh link by calling `/getData` again with `includeDocumentLink=1`.
  **Pluralized Field Names**
    `contractIDs`, `customerIDs`, and `subscriptionIDs` are named as if they were arrays, but each holds a single ID value per contract record — the same convention search filters use, applied (inconsistently) to response fields here. Don't write code that expects an array for these three fields.
  

## 9. Error Handling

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
  "endpoint": "contract",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the contractID of the affected record
  "propertyName": "result"
}}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value (e.g. non-numeric ID, invalid date format). |
| `404` | Contract not found for the supplied identifier. |
| `500` | Internal server error — a developer has been automatically notified. Contact FieldRoutes support if the issue persists. |

### Common Validation Errors

| Condition | Error Message |
| --- | --- |
| No valid subscription provided | `"You must provide a valid subscriptionID or subscriptionLink!"` |
| Subscription not in your office | `"Subscription 123 does not belong to office 5."` |
| Employee not in your office | `"Employee 456 does not belong to office 5."` |
| Contract not in your office (delete/update) | `"Contract 789 does not belong to office 5."` or `"ContractID 789 does not belong to office 5, or Contract does not exist."` |
| Negative contractID on delete | `"contractID must be positive."` |
| Unresolvable subscription link | `"Could not resolve subscriptionLink."` |
| Invalid Base64 file (update) | `"Invalid Base64 encoded file."` |
| File upload failure | `"Failed to upload contract"` |
| Generic server-side failure | `"Something went wrong, sorry about that. A developer has been notified."` |

## 10. Full Examples

### Example 1: Search for Contracts by Customer

```
## Request
POST /api/contract/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerIDs": 500,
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
  "endpoint": "contract",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "contractIDs": [101, 102],
  "propertyName": "contractIDs"
}}
```

### Example 2: Get Contract Data with Document Links

```
## Request
POST /api/contract/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "contractIDs": 101,
  "includeDocumentLink": 1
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
  "endpoint": "contract",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "contracts": [
    {
      "contractID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "contracts"
}}
```

### Example 3: Create an Unsigned Contract and Email Customer

```
## Request
POST /api/contract/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "subscriptionID": 2001,
  "emailCustomer": 1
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
  "requestAction": "create",
  "endpoint": "contract",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the contractID of the affected record
  "propertyName": "result"
}}
```

### Example 4: Create a Signed Contract with Base64 PDF

```
## Request
POST /api/contract/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "subscriptionID": 2001,
  "dateSigned": "2026-04-01",
  "base64EncodedFile": "JVBERi0xLjQKMSAw...",
  "notifyCustomerOnSignedAgreement": 1,
  "employeeID": 55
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
  "requestAction": "create",
  "endpoint": "contract",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the contractID of the affected record
  "propertyName": "result"
}}
```

### Example 5: Update a Contract Description

```
## Request
POST /api/contract/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "contractID": 201,
  "subscriptionID": 2001,
  "description": "Renewed Annual Agreement 2026"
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
  "endpoint": "contract",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the contractID of the affected record
  "propertyName": "result"
}}
```

### Example 6: Delete a Contract

```
## Request
POST /api/contract/delete HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "contractID": 201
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
  "endpoint": "contract",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```

### Example 7: Using subscriptionLink Instead of subscriptionID

```
## Request
POST /api/contract/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "subscriptionLink": "EXT-5001",
  "emailCustomer": 1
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
  "requestAction": "create",
  "endpoint": "contract",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the contractID of the affected record
  "propertyName": "result"
}}
```
