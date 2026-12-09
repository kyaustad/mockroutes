---
title: "Conditions"
slug: "conditions"
updated: 2026-10-16T22:28:55Z
published: 2026-10-16T22:28:55Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/conditions"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Conditions

FR
    FieldRoutes

# Conditions API Reference

Record, resolve, and manage pest conditions found at customer properties, including recommended services and condition photos.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json & multipart/form-data

## 1. Overview

The Conditions API manages **pest conditions** — observations recorded by technicians during inspections or services (e.g., evidence of termites, rodent activity, plumbing leaks). Each condition is tied to a customer, optionally to a specific structure or location on the property, and tracks its discovery, severity, recommended response, and eventual resolution.

Beyond standard CRUD, the endpoint exposes actions to **unresolve** a previously resolved condition, attach **recommended services** that could remediate the condition, and upload **inspection photos** either via multipart upload or Base64-encoded payloads.

Common use-cases include:

- Logging findings from a WDI (wood-destroying insect) inspection against a customer and structure.
- Pre-populating a condition from a reusable `conditionTemplate` so inspectors record consistent descriptions and severities.
- Attaching recommended follow-up services (e.g., termite treatment, moisture remediation) to an open condition so sales can upsell the remediation.
- Uploading before/after photos of a condition from a mobile inspection app.
- Marking a condition resolved when a technician completes the remediation, and auto-stamping the resolution date and responsible appointment.

**Tip**
    Pass `includeRecommendedServices=1` on the `search` action to nest the list of recommended services on each returned condition record in a single round-trip instead of calling `getRecommendedServices` per condition.
  **Office Scoping**
    All condition operations are scoped to the offices associated with your API credentials. Conditions are linked to offices *through* the owning customer (`customers.officeID`), not directly on the condition record.
  **Deleted Customers and Negative `officeID`**
    When a customer is deleted, FieldRoutes soft-deletes the customer and its related records by negating their `officeID` (for example, office `5` becomes `-5`). A negative `officeID` therefore indicates the record belongs to a deleted customer; such records are excluded from normal office-scoped queries.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/condition/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/condition/search HTTP/1.1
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

The following fields are returned in full Condition records when using `get` or `search` with `includeData=1`. Conditions are stored in the `conditions` table, joined to `conditionTypes` for the friendly type name and to `structures` for the structure description.

| Field | Type | Description |
| --- | --- | --- |
| `conditionID` | int | Unique primary key identifying this condition. |
| `customerID` | int | The customer this condition belongs to. Office scoping is resolved through this customer. |
| `structureID` | int | The structure on the customer's property where the condition was observed. `null` if no structure is associated. |
| `structure` | string | Human-readable structure description joined from the `structures` table. |
| `locationID` | int | The specific location (e.g., kitchen, attic) within the structure where the condition was found. |
| `conditionTypeID` | int | The type of condition (foreign key to `conditionTypes`). |
| `conditionType` | string | Friendly name of the condition type, e.g. "Termite Evidence" or "Moisture Damage". |
| `appointmentAdded` | int | Appointment ID during which the condition was discovered. |
| `appointmentResolved` | int | Appointment ID during which the condition was resolved. `null` while the condition is open. |
| `description` | string | Short description of the condition. |
| `details` | string | Extended details or observation notes captured with the condition. |
| `severity` | int | Severity flag: `0` = Low, `1` = Medium, `2` = High. |
| `recommendation` | string | Recommended remedial action at the time of discovery. |
| `correctiveAction` | string | Actual action taken that led to resolution. Set when `resolved=1`; cleared when a condition is unresolved. |
| `responsibleParty` | int | `-1` = None, `0` = Customer, `1` = Company. Identifies who is accountable for remediating the condition. |
| `note` | string | Internal note visible to staff. |
| `dateFound` | datetime | Timestamp when the condition was first logged. |
| `dateResolved` | datetime | Timestamp when the condition was marked resolved. `null` while open. |
| `resolved` | int | `0` = Open, `1` = Resolved. |
| `createdBy` | int | Employee ID of the user who created the condition. |
| `dateCreated` | datetime | Timestamp when the condition record was created. |
| `updatedBy` | int | Employee ID of the user who last modified the condition. |
| `lastUpdated` | datetime | Timestamp of the last update to the record. |
| `recommendedServices` | array | Nested list of recommended services. **Only returned when `includeRecommendedServices=1`** is passed to `search`. Each element contains `conditionServiceID`, `conditionID`, `serviceID`, and `details`. |

**Resolution Side-Effects**
    Setting `resolved` to `1` via `update` automatically stamps `dateResolved` (server time) and copies `appointmentAdded` into `appointmentResolved`. Setting `resolved` to `0` clears `dateResolved`, `appointmentResolved`, and `correctiveAction`.
  

## 12. Error Handling

All error responses share a consistent envelope:

```
{
  "success":   false,
  "errorCode": 1001,
  "error":     "Human-readable description of the error."
}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value. |
| `404` | Record not found for the supplied identifier. |
| `500` | Internal server error — contact FieldRoutes support. |

### Common Validation Errors

| Error Message | Cause |
| --- | --- |
| `Customer {id} does not belong to office.` | The supplied `customerID` is not in any office associated with your API credentials. |
| `Condition {id} does not exist or does not belong to office.` | The supplied `conditionID` is invalid, deleted, or owned by another office. |
| `Condition type {id} does not exist or does not belong to office.` | The supplied `conditionTypeID` is invalid or not in your office. |
| `Structure {id} does not exist or does not belong to customer.` | The `structureID` does not exist, or belongs to a different customer than the condition's `customerID`. |
| `Service {id} does not exist or does not belong to office.` | When calling `createRecommendedService`, the `serviceID` is invalid or outside your office scope. |
| `Condition service {id} does not belong to condition {id}.` | When calling `deleteRecommendedService`, the `conditionServiceID` is not linked to the supplied `conditionID`. |
| `Condition template {id} does not exist.` | The supplied `conditionTemplateID` does not resolve to an active template. |
| `No file uploaded. Send file as multipart/form-data with parameter name uploadFile.` | `createImage` was called without a file under the `uploadFile` form field. |
| `Could not decode Base64 file.` | `createEncodedImage` received an `encodedFile` value that is not valid Base64. |
| `Failed to create condition.` | The condition save succeeded but the resulting `conditionID` could not be resolved (typically a transient database/replication issue). |

## 13. Full Examples

### Example 1: Search Open High-Severity Conditions for a Customer

```
## Request
POST /api/condition/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "customerIDs": [50123],
  "resolved":    0,
  "severity":    2,
  "includeData": 1,
  "includeRecommendedServices": 1
}

## Response (abridged)
{
  "success": true,
  "count":   1,
  "conditionIDs": [1001],
  "conditions": [
    {
      "conditionID":     "1001",
      "customerID":      "50123",
      "description":     "Active termite mudding at sill plate",
      "severity":        "2",
      "resolved":        "0",
      "recommendedServices": [
        { "conditionServiceID": 501, "serviceID": 42, "details": "Full perimeter treatment" }
      ]
    }
  ]
}
```

### Example 2: Create a Condition From a Template

```
## Request
POST /api/condition/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "customerID":          50123,
  "appointmentAdded":    887766,
  "conditionTemplateID": 9
}

## Response
{
  "success": true,
  "result":  1042
}
```

### Example 3: Resolve a Condition

```
## Request
POST /api/condition/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "conditionID":      1001,
  "resolved":         1,
  "correctiveAction": "Completed full perimeter liquid termite treatment."
}

## Response
{
  "success": true,
  "result":  1001
}
```

### Example 4: Unresolve a Condition

```
## Request
POST /api/condition/unresolve HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "conditionID": 1001
}

## Response
{
  "success": true,
  "result":  true
}
```

### Example 5: Attach a Recommended Service

```
## Request
POST /api/condition/createRecommendedService HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "conditionID": 1001,
  "serviceID":   42
}

## Response
{
  "success": true,
  "result":  true
}
```

### Example 6: Upload a Condition Photo (Multipart)

```
## Request
POST /api/condition/createImage HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: multipart/form-data; boundary=----FRBoundary

------FRBoundary
Content-Disposition: form-data; name="conditionID"

1001
------FRBoundary
Content-Disposition: form-data; name="description"

Termite mudding on sill plate
------FRBoundary
Content-Disposition: form-data; name="uploadFile"; filename="termite.jpg"
Content-Type: image/jpeg

<binary image bytes>
------FRBoundary--

## Response
{
  "success": true,
  "result": {
    "conditionImageID": 77,
    "imageLink":        "https://s3.amazonaws.com/.../termite.jpg?..."
  }
}
```

### Example 7: Upload a Base64-Encoded Photo

```
## Request
POST /api/condition/createEncodedImage HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "conditionID": 1001,
  "filename":    "termite.jpg",
  "description": "Termite mudding on sill plate",
  "encodedFile": "/9j/4AAQSkZJRgABAQAAAQABAAD/2wBDAAgG..."
}

## Response
{
  "success": true,
  "result": {
    "conditionImageID": 78,
    "imageLink":        "https://s3.amazonaws.com/.../termite.jpg?..."
  }
}
```

### Example 8: Delete a Condition

```
## Request
POST /api/condition/delete HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "conditionID": 1001
}

## Response
{
  "success": true,
  "result":  true
}
```
