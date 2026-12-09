---
title: "Update"
slug: "contracts-update"
updated: 2026-10-16T22:30:01Z
published: 2026-10-16T22:30:01Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/contracts-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 7. Update

POST
    /api/contract/update

Updates an existing contract with new details or files. You can modify the description, reassign the subscription, upload a new signed document, or change the associated employee. Pass only the fields you wish to change along with the required `contractID`.

**Signed Document Upload**
    If providing a signed document via `base64EncodedFile` or `uploadFile`, the `dateSigned` parameter is required. The contract state will be set to `COMPLETED` and the agreement will be re-signed programmatically.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `contractID` | int | Yes | The ID of the contract to update. Must belong to the office associated with the API credentials. |
| `description` | string | No | Updated description of the contract. |
| `subscriptionID` | int | Cond. | Foreign key to the subscriptions table. Either `subscriptionID` or `subscriptionLink` must be provided to identify the associated subscription. |
| `subscriptionLink` | int | Cond. | Alternative to `subscriptionID`. Resolved to the internal `subscriptionID`. |
| `emailCustomer` | int | No | Set to `1` to email the customer a link to the updated contract. **Default: `0`** |
| `notifyCustomerOnSignedAgreement` | int | No | Set to `1` to notify the customer when a signed agreement is uploaded. **Default: `1`** |
| `base64EncodedFile` | string | No | The Base64-encoded content of a replacement signed contract PDF. Requires `dateSigned`. |
| `uploadFile` | file | No | The replacement signed PDF file via `multipart/form-data`. Requires `dateSigned`. |
| `dateSigned` | date | Cond. | The date the contract was signed. **Required when uploading a signed document.** Accepted formats: `m/d/Y` or `Y-m-d`. |
| `employeeID` | int | No | Foreign key to the employees table. Must belong to one of the API-authorized offices. **Default:** the session employee. |

### Business Rules

- The `contractID` must belong to a customer in the office associated with your API credentials. Ownership is validated before any changes are made.
- A valid `subscriptionID` or `subscriptionLink` must be provided to identify the subscription context.
- When `dateSigned` is provided, the contract state transitions to `COMPLETED` and `blankSignature` is set to `0`. Without `dateSigned`, the contract state is set to `WIP`.
- The `dateUpdated` field is set automatically to the current timestamp on every update.
- Only whitelisted fields are updatable: `description`, `subscriptionID`, `employeeID`, `dateSigned`, `state`, `blankSignature`, `dateUpdated`, `agreement`, `signature`, `emailSent`, `agreementOrForm`, and `formTemplateID`.
- If `base64EncodedFile` contains invalid Base64 data, the request fails with a validation error.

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
  "endpoint": "contract",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the contractID of the affected record
  "propertyName": "result"
}}
```
