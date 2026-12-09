---
title: "Create"
slug: "customers-create"
updated: 2026-10-16T22:30:01Z
published: 2026-10-16T22:30:01Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/customers-create"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create

## 6. Create

POST
    /api/customer/create

Creates a new customer record. All parameters are optional, though you will typically provide at least a name and address. The customer is automatically assigned to the office associated with your API credentials. A billing address record and customer balance row are created automatically.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `fname` | string | No | Customer's first name. |
| `lname` | string | No | Customer's last name. |
| `spouse` | string | No | Spouse or alternate contact name. |
| `companyName` | string | No | Company name for commercial accounts. |
| `commercialAccount` | int | No | `0` = residential (default), `1` = commercial. |
| `address` | string | No | Service street address. |
| `city` | string | No | Service city. |
| `state` | string | No | Two-letter state code (e.g., `TX`). |
| `zip` | string | No | ZIP / postal code. |
| `countryID` | string | No | Two-letter country code (e.g., `US`). |
| `county` | string | No | County name. |
| `countyID` | int | No | Numeric identifier for the county, paired with `county`. |
| `lat` | decimal | No | Latitude of the service address. |
| `lng` | decimal | No | Longitude of the service address. |
| `phone1` | string | No | Primary phone number. |
| `phone2` | string | No | Secondary phone number. |
| `ext1` | string | No | Extension for primary phone. |
| `ext2` | string | No | Extension for secondary phone. |
| `email` | string | No | Customer's email address. |
| `squareFeet` | int | No | Property square footage. |
| `lotSize` | int | No | Lot size in square feet. |
| `mapCode` | string | No | Map code for route planning. |
| `status` | int | No | Customer status. `1` = Active, `0` = Inactive. |
| `aPay` | int | No | Auto-pay mode. `0` = none, `1` = credit card, `2` = ACH. |
| `preferredPayment` | int | No | **Deprecated.** Use the `paymentProfile` endpoint instead. |
| `paidInFull` | int | No | Pay-in-advance preference flag. |
| `maxMonthlyCharge` | decimal | No | Maximum monthly charge limit. |
| `preferredBillingDate` | date | No | Preferred day of the month for billing. |
| `preferredTech` | int | No | Employee ID of the preferred technician. |
| `employeeID` | int | No | Employee ID to credit as the creator of this customer. Must belong to your office. Defaults to the API user. |
| `sourceID` | int | No | Customer source ID (from Admin > Preferences > Customer Sources). |
| `subSourceID` | int | No | Customer sub-source ID (from Admin > Preferences > Customer References > Customer Sub Sources). |
| `billToAccountID` | int | No | Customer ID to bill instead of this customer. Defaults to `0` (self). |
| `billTo` | int | No | Legacy parameter with no effect on the created record — the value is accepted but never read back out. Use `billToAccountID` to set the billing account. |
| `masterAccount` | int | No | Master account customer ID for connected-property groups. `0` if standalone. |
| `customerLink` | string | No | External system identifier for integration mapping. |
| `customerNumber` | int | No | Legacy customer number from a previous system. |
| `regionID` | int | No | Region ID for territory assignment. |
| `divisionID` | int | No | Division ID for multi-division configurations. |
| `subPropertyTypeID` | int | No | Sub-property type ID for property categorization. |
| `specialScheduling` | string | No | Special scheduling instructions or notes. |
| `notes` | string | No | General notes for the customer record. |
| `smsReminders` | int | No | SMS reminder opt-in. `1` = enabled. |
| `phoneReminders` | int | No | Phone call reminder opt-in. `1` = enabled. |
| `emailReminders` | int | No | Email reminder opt-in. `1` = enabled. |
| `dateCancelled` | date | No | Cancellation date, if creating a pre-cancelled customer record. |
| `salesmanAPay` | int | No | Sales rep auto-pay flag. |
| `purpleDragon` | int | No | Sets the Purple Dragon customer flag checkbox. |
| `termiteMonitoring` | int | No | Switch-over / termite monitoring flag. |

### Tax Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `taxRate` | decimal | No | Combined tax rate. Ignored if the office uses ZipTax and the customer does not have a tax override. |
| `stateTax` | decimal | No | State tax rate component. |
| `cityTax` | decimal | No | City tax rate component. |
| `cityCode` | string | No | City tax jurisdiction code, paired with `cityTax`. |
| `countyTax` | decimal | No | County tax rate component. |
| `countyCode` | string | No | County tax jurisdiction code, paired with `countyTax`. |
| `districtTax` | decimal | No | Primary district tax rate. |
| `customTax` | decimal | No | Custom tax rate override. |
| `customCode` | string | No | Custom tax jurisdiction code, paired with `customTax`. |
| `districtCode` | array | No | Array of up to 5 district codes. Mapped to `districtCode1` through `districtCode5`. |
| `zipCityCounty` | string | No | Selects a specific ZipTax jurisdiction record (from the office's ZIP-based tax lookup) to apply to this customer, when the office uses automated ZipTax. |
| `overrideTax` | int | No | Manual tax override. `1` = use the tax rates you send (`taxRate`, `stateTax`, etc.) even when the office uses ZipTax. `0` = let ZipTax calculate the rates from the service address. |
| `systemTaxOverride` | int | No | System ZipTax override flag, normally set by the system during the ZipTax lookup. When `1`, the customer’s ZipTax rate is kept as-is during office-wide tax rate reassignments. In ZipTax offices, the lookup that runs after the save can overwrite the value you send. |

### Billing Address Parameters

If any billing fields are provided, they are saved as the separate billing address. Otherwise, the billing address is initialized from the service address.

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `billingFName` | string | No | Billing first name. |
| `billingLName` | string | No | Billing last name. |
| `billingCompanyName` | string | No | Billing company name. |
| `billingAddress` | string | No | Billing street address. |
| `billingCity` | string | No | Billing city. |
| `billingState` | string | No | Billing state. |
| `billingZip` | string | No | Billing ZIP code. |
| `billingCountryID` | string | No | Billing country code. |
| `billingPhone` | string | No | Billing phone number. |
| `billingEmail` | string | No | Billing email address. |
| `billingPhoneExt` | string | No | Billing phone extension. |
| `billingPhone2` | string | No | Secondary billing phone number. |
| `billingPhone2Ext` | string | No | Extension for secondary billing phone. |
| `billingBusinessContactID` | string | No | Business contact ID for billing. |

**ZipTax Integration**
    If the customer’s office has ZipTax enabled and the customer does not have a manual tax override (`overrideTax = 0`), tax rates are automatically calculated from the service address ZIP code after the customer is created. The ZipTax setting is read from the customer’s office, not from the office of the API key. Any manually supplied `taxRate` value will be ignored in this case, and all sub-fields (stateTax, cityTax, etc.) will be populated by the ZipTax service.
  **Ownership Validation**
    If `billToAccountID`, `employeeID`, or any related foreign key is provided, it must belong to the same office as your API credentials. A mismatch will result in an error.
  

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
  "endpoint": "customer",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the customerID of the affected record
  "propertyName": "result"
}}
```
