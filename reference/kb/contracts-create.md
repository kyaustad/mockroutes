---
title: "Create"
slug: "contracts-create"
updated: 2026-10-16T22:30:01Z
published: 2026-10-16T22:30:01Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/contracts-create"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create

## 6. Create

POST
    /api/contract/create

Creates the default contract for a subscription. The behavior depends on whether a signed document is provided:

- **Unsigned contract:** When no `dateSigned` is provided, the system generates the agreement content from the subscription's template, creates the contract in `WIP` state, and returns a **Magic URL** that logs the customer into the PestPortals signing interface.
- **Signed contract:** When `dateSigned` is provided along with a file (via `base64EncodedFile` or `uploadFile`), the contract is created in `COMPLETED` state and the PDF is uploaded to S3. The agreement is signed programmatically via the API.

**File Upload Methods**
    You can upload a signed PDF in two ways: (1) pass the file content as a Base64-encoded string in the `base64EncodedFile` parameter, or (2) send the file as `multipart/form-data` with the field name `uploadFile`. If using the multipart method, set the request `Content-Type` to `multipart/form-data`.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `subscriptionID` | int | Cond. | Foreign key to the subscriptions table. Either `subscriptionID` or `subscriptionLink` must be provided. |
| `subscriptionLink` | int | Cond. | Alternative to `subscriptionID`. This is the external "SubscriptionID" sent during an API insert through `import/main`. The system resolves this to the internal `subscriptionID`. |
| `emailCustomer` | int | No | Set to `1` to email the customer a link to review and sign the contract. Only applies to unsigned contracts. **Default: `0`** |
| `dateSigned` | date | Cond. | The date the contract was signed. **Required when uploading a signed document.** Accepted formats: `m/d/Y` or `Y-m-d`. When provided, the contract is created in `COMPLETED` state. |
| `base64EncodedFile` | string | No | The Base64-encoded content of the signed contract PDF. Use this parameter when you cannot send a multipart file upload. Requires `dateSigned` to be set. |
| `uploadFile` | file | No | The signed PDF file sent as `multipart/form-data`. Alternative to `base64EncodedFile`. Requires `dateSigned` to be set. |
| `notifyCustomerOnSignedAgreement` | int | No | Set to `1` to send the customer an email with the signed contract and a first-appointment reminder after a signed upload completes. **Default: `1`** |
| `employeeID` | int | No | Foreign key to the employees table. The employee associated with this contract. Must belong to the same office. **Default:** the employee associated with the API session. |

### Business Rules

- Either `subscriptionID` or `subscriptionLink` must be provided. If neither resolves to a valid subscription, the request fails.
- The subscription must belong to the office associated with the API credentials. Cross-office contract creation is not permitted.
- If `employeeID` is provided and greater than zero, it must belong to one of the API-authorized offices.
- When uploading a signed contract, `dateSigned` is required. The system marks the contract as `COMPLETED` and records the signature with initials `API`.
- If the contract creation or file upload fails, a developer is notified automatically and a generic error message is returned to the caller.

### Response

**Unsigned contract** (no `dateSigned`):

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
  "endpoint": "contract",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the contractID of the affected record
  "propertyName": "result"
}}
```

**Signed contract** (with `dateSigned` and file):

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
  "endpoint": "contract",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the contractID of the affected record
  "propertyName": "result"
}}
```
