---
title: "Search / List"
slug: "customers-search-list"
updated: 2026-10-16T22:30:01Z
published: 2026-10-16T22:30:01Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/customers-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/customer/search

Returns a list of customer IDs (and optionally full records) matching the supplied filters. All filters are combined with AND logic. Pass `includeData=1` to receive full customer records alongside the ID list (limited to 1,000 records).

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `officeIDs` | int\|array | No | Filter by one or more office IDs. Defaults to the offices associated with your API credentials. |
| `active` | int | No | Filter by customer status. `1` = Active, `0` = Inactive. When omitted, both active and inactive customers are returned. **Note:** the search parameter is named `active`, but the same field is returned as `status` in customer records. |
| `customerIDs` | int\|array | No | Filter by one or more specific customer IDs. |
| `dateAdded` | date | No | Filter by the exact date the customer was created. |
| `dateAddedStart` | date | No | Return customers created on or after this date (inclusive). Use with `dateAddedEnd` for date ranges. |
| `dateAddedEnd` | date | No | Return customers created on or before this date (inclusive). |
| `dateCancelled` | date | No | Filter by the exact date the customer was cancelled. |
| `dateUpdated` | date | No | Filter by the exact last-updated date. |
| `dateUpdatedStart` | date | No | Return customers updated on or after this date (inclusive). |
| `dateUpdatedEnd` | date | No | Return customers updated on or before this date (inclusive). |
| `fname` | string | No | Filter by customer's first name (exact match). |
| `lname` | string | No | Filter by customer's last name (exact match). |
| `companyName` | string | No | Filter by company name. |
| `email` | string | No | Filter by customer's primary email address. |
| `address` | string | No | Filter by service street address. |
| `city` | string | No | Filter by service city. |
| `state` | string | No | Filter by two-letter state code. |
| `zip` | string | No | Filter by ZIP code. |
| `phone` | int | No | Search across all phone fields (phone1, phone2, additional contact phone). 10-digit number, digits only. |
| `phone1` | int | No | Filter by primary phone number. 10 digits, numbers only. |
| `phone2` | int | No | Filter by secondary phone number. 10 digits, numbers only. |
| `additionalPhone` | int | No | Filter by additional contact phone number. 10 digits, numbers only. |
| `billingPhone` | int | No | Filter by billing phone number. 10 digits, numbers only. |
| `aPay` | int | No | Filter by auto-pay status. `0` = Not on auto-pay, `1` = Auto-pay CC, `2` = Auto-pay ACH. |
| `balance` | int | No | Filter by customer balance amount. Supports operators: `&gt;`, `&lt;`, `&gt;=`, `&lt;=`, `=`, `!=`, `IN`, `BETWEEN`. |
| `responsibleBalance` | int | No | Filter by responsible balance amount. Supports the same operators as `balance`. |
| `balanceAge` | int | No | Filter by balance age in days. Internally mapped to `agingDate`. Supports operators: `&gt;`, `&lt;`, `&gt;=`, `&lt;=`, `=`, `!=`, `IN`, `BETWEEN`. |
| `agingDate` | date | No | Filter by the date the outstanding balance began. |
| `responsibleBalanceAge` | int | No | Filter by responsible balance age in days. Supports the same operators as `balanceAge`. |
| `responsibleAgingDate` | date | No | Filter by the date the responsible balance began. |
| `regionID` | int | No | Filter by the customer's assigned region. |
| `employeeID` | int | No | Filter by the employee who created the customer record. |
| `addedByID` | int | No | Alias for `employeeID` — filter by the employee who added the customer. |
| `masterAccount` | int | No | Filter by master account customer ID (for connected-property groups). |
| `customerLink` | string | No | Filter by external system identifier (the customer link specified on import). |
| `autoPayPaymentProfileID` | int | No | Filter by the auto-pay payment profile ID attached to the customer. |
| `includeData` | bool | No | If `1`, return full customer records in addition to IDs. **Limited to 1,000 rows per request.** |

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
  "requestAction": "search",
  "endpoint": "customer",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "customerIDs": [101, 102],
  "propertyName": "customerIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "customerIDsNoDataExported": [],
  "customers": [
    {
      "customerID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "customers"
}
```
