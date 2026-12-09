---
title: "Create"
slug: "payment-profiles-create"
updated: 2026-10-16T22:30:08Z
published: 2026-10-16T22:30:08Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/payment-profiles-create"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create

## 6. Create

POST
    /api/paymentProfile/create

Creates a new payment profile for a customer. For credit card profiles, you must first tokenize the card through your payment gateway and pass the resulting merchant token/ID. For ACH profiles, provide the bank account and routing number directly (they will be vaulted through the gateway). The newly created profile becomes the active payment profile for the customer for the given payment method (CC or ACH).

**Rate Limit**
    This endpoint is limited to **1 request per second** for bulk operations. Plan your integration accordingly when onboarding multiple customers.
  **Gateway Token Requirements**
    The required combination of `merchantID` and `merchantToken`, and how each is used, depends on your payment gateway. The API-layer validation only requires that **at least one** of the two be supplied for credit-card profiles; gateway-specific requirements below are enforced downstream (or by the resulting profile being unusable for charges).
    

- **Braintree (`brain`):** Both `merchantID` (CreditCardToken) and `merchantToken` (CreditCardTokenID) are required.
- **Element (`element`):** `merchantID` required (Element token); `merchantToken` is not used.
- **NMI (`nmi`):** Either alone is sufficient (at least one required) — but the two trigger different flows. `merchantID` is the NMI Collect.js `payment_token` (standard new-card flow: FieldRoutes vaults it server-side and stores the resulting `customer_vault_id` internally). `merchantToken` is an existing NMI `customer_vault_id` (import flow: pulls the previously-vaulted record into FieldRoutes). If both are supplied, `merchantID` wins.
- **Authorize.net (`authorize`):** Both `merchantID` (CIM `customerProfileId`) and `merchantToken` (CIM `customerPaymentProfileId`) are required **in practice**, even though the API layer does not enforce this. Authorize.net CIM tokens must be created out-of-band before calling this endpoint — this endpoint does not call Authorize.net at create time, it only stores the supplied IDs. If either is missing, subsequent charges through this profile will fail.
- **Payrix (`payrix`):** Either alone is sufficient (at least one required). Payrix terminology is reversed relative to the API field names: `merchantID` carries the Payrix token *value* (looked up at Payrix as `token`), while `merchantToken` carries the Payrix internal token *id* (looked up as `id`). Both retrieve the same token. If both are supplied, `merchantID` wins.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| Core Parameters |
| `customerID` | int | Yes | Foreign key to the customer record. The customer must belong to one of the offices associated with your API credentials. |
| `paymentMethod` | int | Yes | Payment type: `1` = credit card, `2` = ACH. Determines which additional fields are required. |
| `gateway` | string | No | Payment gateway to use: `authorize`, `nmi`, `brain` (Braintree), `element`, or `payrix`. If omitted or unrecognized, the system uses the office's default gateway. |
| Billing Address |
| `billingName` | string | No | Full billing name associated with the payment method. |
| `billingAddress1` | string | No | Primary billing street address. |
| `billingAddress2` | string | No | Secondary billing address line. |
| `billingCity` | string | No | Billing city. |
| `billingState` | string | No | Billing state or province abbreviation. |
| `billingZip` | int | No | Billing ZIP or postal code. |
| `billingCountryID` | string | No | Country code for billing address (e.g., `US`, `CA`). |
| `billingEmail` | string | No | Email address associated with the billing account. |
| Credit Card Parameters (paymentMethod = 1) |
| `merchantID` | string | Cond. | Gateway profile ID / token. **Required for Braintree, Element, and Authorize.net.** Optional for NMI and Payrix (either `merchantID` or `merchantToken` sufficient). Internally maps to `profileID`. Per-gateway semantics: Braintree CreditCardToken; Element token; NMI Collect.js `payment_token` (vault-new flow); Payrix token *value*; Authorize.net CIM `customerProfileId`. See the Gateway Token Requirements callout above. |
| `merchantToken` | string | Cond. | Gateway payment method token. **Required for Braintree and Authorize.net.** Optional for NMI and Payrix (either `merchantID` or `merchantToken` sufficient). Not used by Element. Internally maps to `paymentProfileID`. Per-gateway semantics: Braintree CreditCardTokenID; NMI existing `customer_vault_id` (import flow); Payrix internal token *id*; Authorize.net CIM `customerPaymentProfileId`. See the Gateway Token Requirements callout above. |
| `lastFour` | string | No | Last four digits of the credit card. Useful when the gateway does not automatically provide this during tokenization. |
| ACH Parameters (paymentMethod = 2) |
| `bankName` | string | No | Name of the bank institution. |
| `accountNumber` | string | Cond. | Bank account number. **Required for ACH** unless using Element token import (see note below). |
| `routingNumber` | string | Cond. | Bank routing number (9 digits). **Required for ACH** unless using Element token import. |
| `checkType` | int | No | Check type: `0` = personal (default), `1` = business. |
| `accountType` | int | No | Account type: `0` = checking (default), `1` = savings. |
| Additional Options |
| `autopay` | int | No | Set to `1` to automatically enroll the customer in autopay using this payment profile. Sets the customer's `aPay` field to the payment method type and `autoPayPaymentProfileID` to the new profile ID. |
| `paymentHoldDate` | date | No | Suspend payments until this date (`YYYY-MM-DD`). Useful for grace periods during customer onboarding. |

**Element ACH Token Import**
    For ACH profiles on the Element gateway, you can skip `accountNumber` and `routingNumber` by providing `merchantID` with the Element token. The system will import the bank account details directly from Element. If the token cannot be resolved, the request will fail with an error.
  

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
  "endpoint": "paymentProfile",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the paymentProfileID of the affected record
  "propertyName": "result"
}}
```
