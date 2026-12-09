---
title: "Diagrams"
slug: "diagrams"
updated: 2026-10-16T22:29:04Z
published: 2026-10-16T22:29:04Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/diagrams"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Diagrams

FR
    FieldRoutes

# Diagrams API Reference

Search, retrieve, and update property diagrams and WDO (Wood-Destroying Organism) inspection drawings linked to customer records.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Diagrams API provides access to property diagrams stored in FieldRoutes. Diagrams are visual representations of a customer's property and are primarily used for two purposes: **WDO (Wood-Destroying Organism) inspection reports** and **Property Estimation** drawings used for measurement-based quoting and service planning.

Each diagram is linked to a specific customer record and contains a structured JSON object representing the drawing data (shapes, annotations, dimensions, etc.). Diagrams also carry associated measurement statistics from the `propertyEstimationStats` table, including square footage, linear footage, or quantity values used in service pricing calculations.

Common use-cases include:

- Retrieving all WDO inspection diagrams for a customer to display on a detail page or generate a compliance report.
- Searching for diagrams updated after a specific date to synchronize property data with an external estimating tool.
- Updating measurement values (square footage, linear footage, or quantity) on a property estimation diagram after a field technician completes an on-site survey.
- Pulling diagram objects to render property maps in a custom customer-facing portal.

**Tip**
    The `diagramObject` field is returned as a parsed JSON object when using the `getData` method. When calling `search` with `includeData=1`, inspect this field to render the diagram in your application without additional parsing.
  **Deleted Customers and Negative `officeID`**
    When a customer is deleted, FieldRoutes soft-deletes the customer and its related records by negating their `officeID` (for example, office `5` becomes `-5`). A negative `officeID` therefore indicates the record belongs to a deleted customer; such records are excluded from normal office-scoped queries.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/diagram/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/diagram/search HTTP/1.1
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

The following fields are returned in full Diagram records. Data is sourced from the `diagrams` table (aliased `dd`), joined with `customers` (aliased `cc`) for office scoping, and left-joined with `propertyEstimationStats` (aliased `pe`) for measurement data.

| Field | Type | Description |
| --- | --- | --- |
| `diagram` | int | Unique diagram identifier (primary key, aliased from `diagramID`). |
| `customerID` | int | The customer this diagram belongs to. Used for associating diagrams with service addresses and accounts. |
| `description` | string | Free-text description of the diagram (e.g., "Front yard layout", "Termite inspection - main structure"). |
| `dateCreated` | datetime | Timestamp when the diagram was originally created. |
| `dateUpdated` | datetime | Timestamp of the most recent modification to the diagram. |
| `diagramObject` | array/object | The full diagram drawing data stored as a JSON structure. Contains shapes, coordinates, annotations, and visual elements. Automatically parsed from JSON string to object in `getData` responses. |
| `createdBy` | int | The `employeeID` of the user who created the diagram (e.g., the technician or sales rep who drew it). |
| `diagramType` | string | Classification of the diagram. Allowed values: `WDO` (Wood-Destroying Organism inspection) or `PROPERTY ESTIMATION` (measurement/estimation drawing). |
| `measurement` | int | Numeric measurement value from the property estimation stats (e.g., 1500 for 1,500 sq ft). Sourced from the `propertyEstimationStats` table. |
| `measurementUnit` | string | Unit of measurement for the `measurement` field. Allowed values: `SF` (square footage), `LF` (linear footage), `QTY` (quantity). Stored internally as `categoryType`. |

**Office Scoping**
    Diagram queries are always scoped to the offices associated with your API credentials. The office is determined through the diagram's linked customer record (`customers.officeID`), not stored directly on the diagram itself.
  

## 7. Error Handling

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
  "requestAction": "update",
  "endpoint": "diagram",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the diagramID of the affected record
  "propertyName": "result"
}}
```

Business-logic rejections (e.g., ownership validation failures) return HTTP `200` with `success: false` and a descriptive message. Always check the `success` flag, not only the HTTP status code.

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access the diagrams endpoint. |
| `400` | A required parameter is missing or has an invalid value (e.g., non-numeric `diagramID`, invalid `measurementUnit`). |
| `404` | No diagram found for the supplied `diagramID`. |
| `500` | Internal server error — contact FieldRoutes support. |

### Common Validation Errors

| Condition | Message |
| --- | --- |
| Diagram does not belong to your office | "Diagram {diagramID} does not belong to office {officeID}." |
| Update fails at database level | "Unable to update diagram" |
| Invalid `measurementUnit` value | Validation error for disallowed values (must be `SF`, `LF`, or `QTY`). |

## 8. Full Examples

### Example 1: Search for All WDO Diagrams for a Customer

```
## Request
POST /api/diagram/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "customerID": "500",
  "diagramType": "WDO",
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
  "endpoint": "diagram",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "diagramIDs": [101, 102],
  "propertyName": "diagramIDs"
}}
```

### Example 2: Get Full Diagram Data by ID

```
## Request
POST /api/diagram/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "diagramIDs": "1001"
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
  "endpoint": "diagram",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "diagrams": [
    {
      "diagramID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "diagrams"
}}
```

### Example 3: Update Measurement on a Property Estimation Diagram

```
## Request
POST /api/diagram/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "diagramID": "1001",
  "measurement": "2750",
  "measurementUnit": "SF"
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
  "endpoint": "diagram",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the diagramID of the affected record
  "propertyName": "result"
}}
```

### Example 4: Search for Recently Updated Diagrams (Incremental Sync)

```
## Request
POST /api/diagram/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "dateUpdated": "2026-04-01",
  "officeID": "3"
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
  "endpoint": "diagram",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "diagramIDs": [101, 102],
  "propertyName": "diagramIDs"
}}
```

### Example 5: Update Failed - Ownership Violation

```
## Request
POST /api/diagram/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "diagramID": "9999",
  "measurement": "500"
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
  "endpoint": "diagram",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the diagramID of the affected record
  "propertyName": "result"
}}
```
