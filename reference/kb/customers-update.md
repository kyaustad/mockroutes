---
title: "Update"
slug: "customers-update"
updated: 2026-10-16T22:30:01Z
published: 2026-10-16T22:30:01Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/customers-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 7. Update

POST
    /api/customer/update

Modifies an existing customer record. Only the fields you include in the request will be updated; all other fields remain unchanged. Accepts the same parameters as `/create` with the addition of the required `customerID`.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `customerID` | int | Yes | Primary key of the customer to update. Must belong to your authorized office(s). |
| All parameters from the Create endpoint are accepted as optional fields. See Section 6 for the full list. |

**Auto-Pay Behavior**
    When turning auto-pay **on** (`aPay=1` or `aPay=2`) without specifying `autoPayPaymentProfileID`, the system automatically selects the first available active payment profile matching the requested payment method (CC or ACH). If no matching profile exists, auto-pay is silently set back to `0`. When turning auto-pay **off** (`aPay=0`), the `autoPayPaymentProfileID` is automatically cleared.
  **ZipTax and Tax Overrides**
    In offices that use ZipTax (based on the customer’s office settings), tax rates are recalculated from the service address after every update unless the customer has `overrideTax = 1`. A `taxRate` you send is only saved when ZipTax is off or the customer has a manual override. Turning the override off (`overrideTax` from `1` to `0`) recalculates the rates but leaves `systemTaxOverride` at its current value.
  **Email Validation**
    If an invalid email is supplied in the `email` field, it will be silently ignored rather than causing an error. The existing email on the customer record will remain unchanged.
  **Status Changes**
    Changing the customer `status` field triggers additional business logic (e.g., cancellation workflows). Make sure status transitions are intentional.
  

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
  "endpoint": "customer",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the customerID of the affected record
  "propertyName": "result"
}}
```
