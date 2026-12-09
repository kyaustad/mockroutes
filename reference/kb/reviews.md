---
title: "Reviews"
slug: "reviews"
updated: 2026-10-16T22:29:34Z
published: 2026-10-16T22:29:34Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/reviews"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Reviews

FR
    FieldRoutes

# Reviews API Reference

Retrieve, create, update, and delete customer feedback and star ratings tied to service appointments.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Reviews API manages **customer feedback** (stored in the `customerFeedback` table) — star ratings and free-text comments that customers leave after service appointments. Each review is linked to a specific customer, appointment, and office, providing a direct feedback loop between field service delivery and customer satisfaction.

Common use-cases include:

- Displaying customer testimonials and star ratings on a public-facing website or marketing portal.
- Building internal dashboards that aggregate review scores by office, zip code, or city to identify service quality trends.
- Collecting post-appointment feedback from a custom mobile app or follow-up email workflow.
- Filtering and exporting reviews with sensitive information (credit cards, phone numbers, emails) automatically redacted.

**Tip**
    Use the `getData` endpoint with `pruneSensitiveInfo=1` and `pruneProfanity=1` to safely display review text on public pages without manual moderation.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/review/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/review/search HTTP/1.1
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

The following fields are returned in full Review records (sourced from the `customerFeedback` table).

| Field | Type | Description |
| --- | --- | --- |
| `feedbackID` | int | Unique primary key of the customer feedback record. |
| `officeIDs` | int | The FieldRoutes office that owns this review. Scoped by the API key's office access. |
| `customerID` | int | Foreign key to the `customers` table. The customer who submitted the feedback. |
| `appointmentID` | int | Foreign key to the `appointments` table. The service appointment this review is associated with. |
| `date` | datetime | Timestamp when the feedback was submitted (stored as `time` in the database). |
| `starRating` | int | Integer star rating from `1` (lowest) to `5` (highest). |
| `feedback` | string | Free-text feedback comment provided by the customer. |
| `favorable` | int | Whether the review is considered favorable. `1` = favorable, `0` = unfavorable. |
| `Customer` | object | Nested customer object (only present when `includeCustomers=1` is passed to `getData`). Contains the full customer record. |
| `profane` | bool | Only present when `pruneProfanity=1` is passed. `true` if the original feedback contained profanity that was masked. |

**Conditional Fields**
    The `Customer` object and `profane` flag are not included by default. They appear only when the corresponding parameters are sent with the `getData` request.
  

## 10. Error Handling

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
  "requestAction": "delete",
  "endpoint": "review",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access the reviews endpoint. |
| `400` | A required parameter is missing or has an invalid value (e.g. non-numeric ID, missing `starRating`). |
| `404` | No feedback record found for the supplied `feedbackID`. |
| `500` | Internal server error — contact FieldRoutes support. |

### Common Validation Errors

| Condition | Error Message |
| --- | --- |
| Customer does not belong to the authenticated office | `Customer {id} does not belong to office {officeID}.` |
| Appointment does not belong to the authenticated office | `Appointment {id} does not belong to office {officeID}.` |
| Feedback record does not belong to the authenticated office | `Feedback {id} does not belong to office {officeID}.` |
| Failed to create the feedback record | `Unable to create customerFeedback item` |
| Failed to update the feedback record | `Unable to update customerFeedback` |

## 11. Full Examples

### Example 1: Search for Favorable 5-Star Reviews

```
## Request
POST /api/review/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "starRating": 5,
  "favorable": 1,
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
  "endpoint": "review",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "reviewIDs": [101, 102],
  "propertyName": "reviewIDs"
}}
```

### Example 2: Get Reviews with Customer Data and Sanitization

```
## Request
POST /api/review/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "includeCustomers": 1,
  "pruneSensitiveInfo": 1,
  "pruneProfanity": 1,
  "feedbackIDs": [101, 102]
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
  "endpoint": "review",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "reviews": [
    {
      "feedbackID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "reviews"
}}
```

### Example 3: Create a New Review

```
## Request
POST /api/review/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "appointmentID": 8050,
  "customerID": 600,
  "starRating": 4,
  "feedback": "Good service, but arrived a bit late.",
  "time": "2026-04-01 09:00:00"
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
  "requestAction": "create",
  "endpoint": "review",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the feedbackID of the affected record
  "propertyName": "result"
}}
```

### Example 4: Update a Review's Star Rating

```
## Request
POST /api/review/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "feedbackID": 210,
  "starRating": 5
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
  "endpoint": "review",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the feedbackID of the affected record
  "propertyName": "result"
}}
```

### Example 5: Get Review Summary by City

```
## Request
POST /api/review/summary HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "startTime": "2026-01-01",
  "endTime": "2026-03-31",
  "cities": ["Dallas", "Plano"]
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
  "requestAction": "summary",
  "endpoint": "review",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the feedbackID of the affected record
  "propertyName": "result"
}}
```

### Example 6: Delete a Review

```
## Request
POST /api/review/delete HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: abc123
authenticationKey:   xyz789
Content-Type: application/json

{
  "feedbackID": 210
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
  "requestAction": "delete",
  "endpoint": "review",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```
