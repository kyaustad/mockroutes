---
title: "Chemical Uses"
slug: "chemical-uses"
updated: 2026-10-16T22:28:50Z
published: 2026-10-16T22:28:50Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/chemical-uses"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Chemical Uses

FR
    FieldRoutes

# Chemical Uses API Reference

Search and retrieve chemical usage records associated with pest control service appointments.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Chemical Uses API provides read-only access to **chemical usage records** logged during pest control service appointments. Each chemical use record captures exactly which chemical product was applied, the quantity and concentration used, the target insects treated, the locations where the chemical was applied, and the mix ratio details. These records are created when a technician completes a service appointment and logs the chemicals used on the associated chemical ticket.

Chemical use records are linked to **chemical tickets** (`chemicalTickets` table), which in turn are associated with appointments, customers, services, and offices. This means you can filter chemical usage data by any of these related entities.

Common use-cases include:

- Generating regulatory compliance reports showing all chemicals applied at a customer property over a given date range.
- Building dashboards that track chemical inventory consumption across offices and service routes.
- Retrieving detailed application records (dilution rates, dosages, EPA lot numbers) for auditing and state reporting requirements.
- Integrating chemical usage data with third-party environmental or safety compliance systems.

**Read-Only Endpoint**
    The Chemical Uses endpoint supports `search` and `get` operations only. Chemical usage records are created and updated through the Appointments API when technicians complete service visits and log chemical applications. There are no create, update, or delete operations available on this endpoint.
  **Result Limits**
    The `search` endpoint returns a maximum of **50,000 IDs** per request. The `get` (data retrieval) endpoint returns a maximum of **1,000 full records** per request. For large result sets, use date-range filters or office-level filters to paginate through data.
  **Global vs. Office-Specific Records**
    A record with `officeID = -1` is global and available to all offices rather than belonging to a single office. Office-specific records are visible only to their owning office. When querying, filter by `officeIDs` to retrieve the correct set for your context.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/chemicalUse/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/chemicalUse/search HTTP/1.1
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

The following fields are returned in full Chemical Use records. Data is sourced from the `chemicalsUsed` table (aliased `cu`) joined to `chemicalTickets` (aliased `ct`), with left joins to `locationsTreated` and `insectsTreated` for multi-value fields.

| Field | Type | Description |
| --- | --- | --- |
| `chemicalUseID` | int | Unique primary key identifying this chemical usage record. |
| `chemicalID` | int | Foreign key referencing the chemical product that was applied. Use the Chemicals endpoint to look up product details (name, EPA registration number, active ingredients). |
| `officeID` | int | The FieldRoutes office that owns the associated chemical ticket. Used for multi-office filtering and access control. A value of `-1` indicates a global record available to all offices. |
| `appointmentID` | int | The appointment during which this chemical was applied. Links to the Appointments endpoint for scheduling and route details. |
| `customerID` | int | The customer whose property received the chemical treatment. Links to the Customers endpoint. |
| `serviceID` | int | The service subscription under which the appointment was performed. Links to the Subscriptions endpoint. |
| `dilution` | decimal | The dilution rate at which the chemical was mixed, expressed as a ratio (e.g., `0.06` for a 6% dilution). Used in regulatory reporting to document application strength. |
| `dosage` | decimal | The dosage rate applied, typically expressed in the chemical's label unit per area treated. Represents the concentration of active ingredient per unit of application. |
| `amount` | decimal | The total volume or weight of the diluted (ready-to-use) product applied, measured in the unit specified by the `unit` field. |
| `concentratedAmount` | decimal | The amount of concentrated (undiluted) product used before mixing, measured in the unit specified by `concentratedUnit`. Used for inventory tracking and cost calculations. |
| `concentratedUnit` | string | The unit of measure for the concentrated product amount (e.g., `"oz"`, `"ml"`, `"lb"`, `"g"`). |
| `unit` | string | The unit of measure for the diluted application amount (e.g., `"gal"`, `"oz"`, `"lb"`, `"l"`). |
| `targetInsects` | array<int> | Array of insect type IDs that this chemical application was targeting. Sourced from the `insectsTreated` lookup table. Each value references a pest/insect type record. |
| `locationsTreated` | array<int> | Array of location IDs where this chemical was applied (e.g., exterior perimeter, interior rooms, crawlspace). Sourced from the `locationsTreated` lookup table. |
| `applicationMethod` | int | Identifier for the method of application used (e.g., spray, bait, granular, dust, fumigation). The specific mapping of IDs to method names is configured per account. |
| `squareFoot` | int | The area treated in square feet. Used for per-area dosage calculations and regulatory reporting of treatment coverage. |
| `structureID` | int | Identifier for the structure or building where the chemical was applied, if the customer property has multiple structures defined. |
| `mixRatioNumerator` | decimal | The numerator of the mix ratio (e.g., `1.5` in a 1.5 oz / 1 gal ratio). Represents the amount of concentrated product in the mix formula. |
| `mixRatioNumeratorUnit` | string | The unit of measure for the mix ratio numerator (e.g., `"oz"`, `"ml"`). |
| `mixRatioDenominator` | decimal | The denominator of the mix ratio (e.g., `1` in a 1.5 oz / 1 gal ratio). Represents the carrier volume in the mix formula. |
| `mixRatioDenominatorUnit` | string | The unit of measure for the mix ratio denominator (e.g., `"gal"`, `"l"`). |
| `activeIngredientRate` | decimal | The rate of active ingredient applied, typically expressed as a percentage or weight-per-area. Required by many state regulatory agencies for pesticide usage reporting. |
| `epaLot` | string | The EPA lot number or batch identifier for the chemical product used. Enables lot-level traceability for product recalls or quality investigations. |
| `pestControlCode` | int | A pest control classification code used for state-level regulatory reporting. The specific code mapping varies by jurisdiction. |
| `dateCreated` | datetime | Timestamp when the chemical ticket was originally created (`YYYY-MM-DD HH:MM:SS`). |
| `createdBy` | datetime | Identifier or timestamp indicating who or when the chemical ticket was created. Sourced from the chemical ticket record. |
| `dateUpdated` | datetime | Timestamp of the last modification to this chemical use record (`YYYY-MM-DD HH:MM:SS`). |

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
  "endpoint": "chemicalUse",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the chemicalUseID of the affected record
  "propertyName": "result"
}}
```

Business-logic rejections (e.g. validation failures) return HTTP `200` with `success: false` and a `message` field instead of `error`. Always check the `success` flag, not only the HTTP status.

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint or the requested office. |
| `400` | A required parameter is missing or has an invalid value (e.g., non-numeric ID, invalid date format). |
| `404` | No chemical use record found for the supplied identifier(s). |
| `200` + `success:false` | Business rule violation or empty result set. Check the `message` or `error` field for details. |
| `500` | Internal server error -- contact FieldRoutes support. |

### Common Error Scenarios

| Condition | Behavior |
| --- | --- |
| No filters provided to `/search` | Returns all chemical use IDs accessible to your credentials (up to 50,000). Consider providing filters to narrow results. |
| Requested IDs belong to a different office | Records are silently excluded from the response. The `count` field reflects only records you have access to. |
| More than 50,000 matching records | Only the first 50,000 IDs are returned. Use date or office filters to paginate through larger data sets. |
| More than 1,000 IDs passed to `/get` | Only the first 1,000 records are returned. Split large ID sets into batches. |

## 7. Full Examples

### Example 1: Search Chemical Uses by Customer

```
## Request
POST /api/chemicalUse/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerID": 500,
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
  "endpoint": "chemicalUse",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "chemicalUseIDs": [101, 102],
  "propertyName": "chemicalUseIDs"
}}
```

### Example 2: Search by Chemical Product Across Offices

```
## Request
POST /api/chemicalUse/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "chemicalID": 42,
  "officeIDs": "3,7,12"
}
```

### Example 3: Get Full Records by IDs

```
## Request
POST /api/chemicalUse/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "chemicalUseIDs": "1001,1002,1003"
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
  "endpoint": "chemicalUse",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "chemicalUseIDs": [101, 102],
  "propertyName": "chemicalUseIDs"
}}
```

### Example 4: Incremental Sync Using dateUpdated

```
## Request -- fetch records modified since last sync
POST /api/chemicalUse/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "dateUpdated": "2026-04-01",
  "officeIDs": 3,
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
  "endpoint": "chemicalUse",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "chemicalUseIDs": [101, 102],
  "propertyName": "chemicalUseIDs"
}}
```

### Example 5: Chemical Uses for a Specific Appointment

```
## Request -- retrieve all chemicals applied during appointment #87654
POST /api/chemicalUse/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "appointmentID": 87654,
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
  "endpoint": "chemicalUse",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "chemicalUseIDs": [101, 102],
  "propertyName": "chemicalUseIDs"
}}
```
