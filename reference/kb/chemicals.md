---
title: "Chemicals"
slug: "chemicals"
updated: 2026-10-16T22:28:52Z
published: 2026-10-16T22:28:52Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/chemicals"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Chemicals

FR
    FieldRoutes

# Chemicals API Reference

Retrieve and search chemical product records used in pest control service delivery, including active ingredients, mix ratios, EPA registration data, and target pest mappings.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Chemicals API provides read-only access to the chemical product catalog configured for your FieldRoutes account. Each chemical record contains regulatory identifiers (EPA registration number), formulation details (active ingredients, concentration percentages, mix ratios), measurement and application configuration, and links to safety data sheets (SDS/MSDS) and product labels.

Chemicals are associated with one or more **target issues** (pest/insect IDs) that define which pests the product is effective against. Each chemical can also carry a nested array of **active ingredients** with their individual name and percentage concentration.

Common use-cases include:

- Building a chemical product catalog in an external system for field technician reference during service delivery.
- Synchronizing chemical records with a third-party compliance or regulatory reporting platform using EPA numbers and active ingredient data.
- Populating dropdown selections in a custom service scheduling interface that maps chemicals to target pests.
- Generating customer-facing service reports that detail which chemicals were available or used during a treatment.

**Read-Only Endpoint**
    The Chemicals API supports `search` and `get` operations only. Chemical records are managed through the FieldRoutes application UI. To record chemical usage on a specific appointment, see the **Chemical Uses** API endpoint.
  **Office Scoping**
    Chemical records are scoped to the office(s) associated with your API credentials. Chemicals with `officeID = -1` are global and visible to all offices. The API automatically filters results to your authorized offices.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/chemical/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/chemical/search HTTP/1.1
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

### 3.1 Chemical Record

The following fields are returned in full Chemical records when `includeData=1` is passed to the search endpoint or when retrieving a single record via the get endpoint.

| Field | Type | Description |
| --- | --- | --- |
| `chemicalID` | int | Unique primary key identifying this chemical record. |
| `officeID` | int | The FieldRoutes office that owns this chemical. `-1` indicates a global chemical visible to all offices. |
| `name` | string | Display name of the chemical product (e.g., "Termidor SC", "Demand CS"). |
| `manufacturer` | string | Name of the chemical manufacturer or supplier. |
| `label` | string | Product label text or short identifier. |
| `description` | string | Extended description of the chemical product, its formulation, or intended use. |
| `epaNumber` | string | EPA registration number assigned to this product. Required for regulatory compliance reporting. |
| `ingredient1` | string | Name of the first legacy active ingredient. For structured ingredient data, use the nested `activeIngredients` array. |
| `percent1` | decimal | Concentration percentage of the first legacy active ingredient. |
| `ingredient2` | string | Name of the second legacy active ingredient. |
| `percent2` | decimal | Concentration percentage of the second legacy active ingredient. |
| `ingredient3` | string | Name of the third legacy active ingredient. |
| `percent3` | decimal | Concentration percentage of the third legacy active ingredient. |
| `defaultDilution` | decimal | Default dilution ratio for this chemical when mixed for application. |
| `concentratedUnit` | string | Unit of measure for the concentrated (undiluted) form (e.g., "oz", "ml"). |
| `dilutedUnit` | string | Unit of measure for the diluted (ready-to-apply) form (e.g., "gal", "L"). |
| `inventoryUnit` | string | Unit of measure used for inventory tracking (e.g., "bottle", "case"). |
| `applicationRate` | string | Recommended application rate as a free-text value (e.g., "0.8 oz per 1000 sq ft"). |
| `mixRatioNumerator` | decimal | Numerator of the mix ratio (e.g., `1.0` in a 1:128 ratio). |
| `mixRatioNumeratorUnit` | string | Unit for the mix ratio numerator (e.g., "oz"). |
| `mixRatioDenominator` | decimal | Denominator of the mix ratio (e.g., `128.0` in a 1:128 ratio). |
| `mixRatioDenominatorUnit` | string | Unit for the mix ratio denominator (e.g., "gal"). |
| `activeIngredientRate` | decimal | Rate of active ingredient per unit of application. |
| `measurementType` | int | Numeric code identifying the measurement system used for this chemical (e.g., volume vs. weight). |
| `defaultApplicationMethod` | int | ID of the default application method for this chemical. References the Application Methods endpoint. |
| `type` | int | Chemical type classification code (e.g., insecticide, herbicide, rodenticide). |
| `visible` | int | Visibility flag. `1` = visible and available for selection, `0` = hidden from technician UIs. |
| `isBait` | int | Indicates whether this chemical is a bait product. `1` = bait, `0` = non-bait. |
| `sentriconBaitTypeID` | int | Sentricon bait type identifier. Only populated for Sentricon-compatible bait products; `0` otherwise. |
| `availableToTermite` | int | Whether this chemical is available for termite treatment services. `1` = yes, `0` = no. |
| `pestControlCode` | int | Pest control category code used for state-level regulatory reporting. |
| `image` | string | URL or path to the product image, if configured. |
| `links` | string | Additional reference links associated with the chemical (URL or comma-separated URLs). |
| `msdsLink` | string | URL to the Material Safety Data Sheet (MSDS/SDS) document for this chemical. |
| `labelLink` | string | URL to the product label document. |
| `targetIssues` | array<int> | Array of insect/pest IDs that this chemical targets. References the Insects endpoint. Example: `[1, 5, 12]`. |
| `activeIngredients` | array | Nested array of active ingredient objects. Each contains `activeIngredientID`, `chemicalID`, `name`, and `percentage`. See section 3.2. |

### 3.2 Active Ingredient (nested object)

Each chemical record may contain zero or more active ingredient entries in the `activeIngredients` array. This structured data supplements the legacy `ingredient1`/`percent1` fields.

| Field | Type | Description |
| --- | --- | --- |
| `activeIngredientID` | int | Unique primary key of the active ingredient record. |
| `chemicalID` | int | The parent chemical this ingredient belongs to. |
| `name` | string | Name of the active ingredient (e.g., "Fipronil", "Bifenthrin"). |
| `percentage` | decimal | Concentration percentage of this active ingredient in the formulation. |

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
  "requestAction": "search",
  "endpoint": "chemical",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "chemicalIDs": [101, 102],
  "propertyName": "chemicalIDs"
}}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "chemicalIDsNoDataExported": [],
  "chemicals": [
    {
      "chemicalID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "chemicals"
}}
```

Business-logic rejections return HTTP `200` with `success: false` and a `message` field instead of `error`. Always check the `success` flag, not only the HTTP status.

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access the Chemicals endpoint. |
| `400` | A required parameter is missing or has an invalid value (e.g., non-numeric chemical ID). |
| `404` | No chemical record found for the supplied identifier(s). |
| `200` + `success:false` | Business rule violation or empty result set. Check the `message` or `error` field for details. |
| `500` | Internal server error — contact FieldRoutes support. |

### Common Error Scenarios

| Condition | Behavior |
| --- | --- |
| No filters provided to search | Returns all chemical IDs for the authorized office(s), up to the 50,000-row limit. |
| Invalid `chemicalIDs` format | Returns `400` with an error describing the expected integer or array format. |
| `includeData=1` with more than 1,000 matching records | Data is returned for the first 1,000 records only. Use narrower filters or paginate by ID ranges. |
| Requesting chemicals from an unauthorized office | Those records are silently excluded from results (no error is raised). |

## 7. Full Examples

### Example 1: Search All Visible Chemicals

```
## Request
POST /api/chemical/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "visible": 1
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
  "endpoint": "chemical",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "chemicalIDs": [101, 102],
  "propertyName": "chemicalIDs"
}}
```

### Example 2: Search by Name with Full Data

```
## Request
POST /api/chemical/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "name": "Termidor%20SC",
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
  "endpoint": "chemical",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "chemicalIDs": [101, 102],
  "propertyName": "chemicalIDs"
}}
```

### Example 3: Get Specific Chemical by ID

```
## Request
POST /api/chemical/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "chemicalIDs": 101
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
  "endpoint": "chemical",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "chemicals": [
    {
      "chemicalID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "chemicals"
}}
```

### Example 4: Search Chemicals Across Multiple Offices

```
## Request — pass officeIDs=0 to search all authorized offices
POST /api/chemical/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "officeIDs": 0,
  "visible": 1,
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
  "endpoint": "chemical",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "chemicalIDs": [101, 102],
  "propertyName": "chemicalIDs"
}}
```

### Example 5: Search Using Operator Syntax

```
## Request — find chemicals whose name contains "Demand"
POST /api/chemical/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "name[operator]": "LIKE",
  "name[value]": "%25Demand%25",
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
  "endpoint": "chemical",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "chemicalIDs": [101, 102],
  "propertyName": "chemicalIDs"
}}
```
