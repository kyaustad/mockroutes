---
title: "Things to Know Before Using the API"
slug: "things-to-know-before-using-the-api"
updated: 2026-10-29T16:48:36Z
published: 2026-10-29T16:48:36Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/things-to-know-before-using-the-api"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Things to Know Before Using the API

FR
    FieldRoutes

# Things to Know Before Using the API

Essential concepts, limits, and best practices for integrating with the FieldRoutes API.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Method:** POST (all endpoints)**Format:** application/json

## 1. Base URL

All API requests are made against your company's unique subdomain using the following pattern:

```
# URL pattern
{yoursubdomain}.fieldroutes.com/api/{endpoint}/{action}
```

### Example

```
https://mycompany.fieldroutes.com/api/customer/search
```

The `{endpoint}` identifies the resource (e.g., `customer`, `appointment`, `ticket`) and the `{action}` identifies the operation (e.g., `search`, `get`, `create`, `update`, `delete`).

**HTTP Method**
    All API requests use the **POST** method, regardless of the action being performed.
  

### Common URL Mistakes

These are the most frequent URL errors seen from new integrations:

**Do not include a version segment in the path**
    The FieldRoutes API has no versioned path prefix. Requests to `/api/v1/customer/search` or `/v2/customer/search` will return a 404. The correct path is simply `/api/customer/search`.
  **There is no `technicians` endpoint**
    The resource name is `employee`, not `technician` or `technicians`. Use `/api/employee/search`, `/api/employee/get`, etc.
  **GET and PUT requests are not supported**
    Every request — including reads — must use **HTTP POST**. Sending a GET or PUT will result in a failed or unexpected response. Pass all filters and parameters in the JSON request body.
  

## 2. Authentication

Every API request requires two credentials in order to be validated. These can be provided either as **HTTP headers** on the request or as **parameters in the request body**.

### Required Parameters

| Parameter | Type | Description |
| --- | --- | --- |
| `authenticationKey` | string | Your API key, provided by FieldRoutes. |
| `authenticationToken` | string | Your API token, provided by FieldRoutes. |

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/customer/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Include credentials in the POST body
POST /api/customer/search HTTP/1.1
Host: mycompany.fieldroutes.com
Content-Type: application/json

{
  "authenticationToken": "YOUR_AUTH_TOKEN",
  "authenticationKey": "YOUR_AUTH_KEY",
  "status": 1
}
```

**Security Note**
    Never expose your API credentials in client-side code or public repositories. Rotate keys immediately if they are compromised.
  

## 3. Search Endpoint Limits (50,000 IDs)

Search endpoints (e.g., `customer/search`) have a **return limit of 50,000 IDs** per request.

If a response returns exactly 50,000 IDs, there are likely more records that were not included. To retrieve the remaining records, you must **paginate** using the primary key as a cursor.

### Pagination Strategy

1. Make your initial search request.
2. If the result contains exactly 50,000 IDs, note the **last ID** in the set.
3. Make a follow-up request filtering on the primary key using the `&gt;` operator with the last ID as the value.
4. Repeat until a result set of **fewer than 50,000** IDs is received.

### Example — Paginating customer/search

```
## First request
POST /api/customer/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "status": 1
}

## Response — exactly 50,000 IDs returned (more records exist)
{
  "success": true,
  "count": 50000,
  "customerIDs": [1, 2, 3, ... 12345]   // last ID is 12345
}
```

```
## Follow-up request — filter past the last ID
POST /api/customer/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "status": 1,
  "customerIDs": {
    "operator": ">",
    "value": 12345
  }
}

## Response — fewer than 50,000 means this is the last page
{
  "success": true,
  "count": 8320,
  "customerIDs": [12346, 12347, ... 20665]
}
```

**Tip**
    Continue paginating until you receive a set with fewer than 50,000 IDs. That is your signal that all records have been retrieved.
  

## 4. Get Endpoint Limits (1,000 Entities)

Get endpoints (e.g., `customer/get`) have a **return limit of 1,000 entities** per request. To retrieve more records, break your requests into batches of up to 1,000 IDs each.

### Batching Strategy

1. After a search returns a list of IDs, split those IDs into groups of 1,000.
2. Send a separate get request for each batch.
3. Combine the results on your end.

### Example — Batching customer/get

```
## Batch 1 — first 1,000 IDs
POST /api/customer/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "customerIDs": [1, 2, 3, ... 1000]
}

## Batch 2 — next 1,000 IDs
POST /api/customer/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "customerIDs": [1001, 1002, 1003, ... 2000]
}
```

**Best Practice**
    Place the `authenticationKey` and `authenticationToken` as the **last parameters** in the request body. This ensures that if the request is truncated or partially sent, it will not execute without valid credentials.
  

## 5. Global Keys & Office Scope

A **global API key** has access to all offices under your account. When using a global key, you must specify which office(s) to target depending on the type of request.

  
  

### Write Requests (create, update, delete)

Write operations target a **single office**. Include the `officeID` field (singular) to specify which office the request applies to.

```
## Create a customer in office 8
POST /api/customer/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "fname": "Jane",
  "lname": "Doe",
  "officeID": 8            // targets office 8
}
```

  
  

### Read Requests (search, get)

Search and get actions use the `officeIDs` field (**plural**) to control which offices are included in the results.

| Value | Behavior |
| --- | --- |
| `officeIDs: 0` | Search across **all offices**. |
| `officeIDs: [2, 3, 6, 23]` | Search only the specified offices. |
| `officeIDs: [4]` | Search a single specific office. |

```
## Search all offices
{
  "officeIDs": 0,
  "status": 1
}

## Search specific offices
{
  "officeIDs": [2, 3, 6, 23],
  "status": 1
}

## Search a single office
{
  "officeIDs": [4],
  "status": 1
}
```

**Default Office Fallback**
    When a global key is used and no `officeID` is provided, the API defaults to the key's fallback office, which is usually **office 1**. This can cause records to be created in or searched from the wrong office. Always include the appropriate office parameter.
  

## 6. Key Grouping

By default, each API key has its own distinct **read and write rate limits**. However, API keys can be **grouped together** by request so that their limits and usage are aggregated into a common pool.

When keys are grouped:

- All keys in the group share the same rate limit counters.
- The group's total limits are the **combined sum** of each member key's individual limits.
- Usage by any key in the group counts against the shared pool.

**How to Request**
    Key grouping is configured by FieldRoutes on your behalf. Contact your FieldRoutes account team to have keys grouped together.
  

## 7. Rate Limits

The API enforces rate limits on a **per-key** basis (or per-group if keys are grouped). Limits are tracked separately for read and write operations, across both per-minute and per-day windows.

### Limit Categories

| Limit | Scope | Description |
| --- | --- | --- |
| Read requests per minute | Per key / group | Maximum number of search/get requests allowed per minute. |
| Read requests per day | Per key / group | Maximum number of search/get requests allowed per day. |
| Write requests per minute | Per key / group | Maximum number of create/update/delete requests allowed per minute. |
| Write requests per day | Per key / group | Maximum number of create/update/delete requests allowed per day. |

Every API response includes your current usage and limits in the `tokenUsage` and `tokenLimits` fields, so you can monitor your consumption in real time.

### Example — Usage in Response

```
{
  "success": true,
  // ... response data ...
  "tokenUsage": {
    "requestsReadToday": 142,
    "requestsWriteToday": 38,
    "requestsReadInLastMinute": 5,
    "requestsWriteInLastMinute": 1
  },
  "tokenLimits": {
    "limitReadRequestsPerMinute": 100,
    "limitReadRequestsPerDay": 10000,
    "limitWriteRequestsPerMinute": 50,
    "limitWriteRequestsPerDay": 5000
  }
}
```

**HTTP 429 — Rate Limit Exceeded**
    When a rate limit is exceeded, the API returns HTTP status `429` with an error message indicating which limit was reached. Wait until the window resets (next minute or next day) before retrying.
  

## 8. DateTime Fields & Timezone

All datetime values in the FieldRoutes database are stored in **PST (America/Los_Angeles)**. The API returns them exactly as stored — **no timezone conversion is applied**.

If your integration operates in a different timezone, you must convert dates accordingly when:

- **Sending data** — Convert your local date/time values to PST before passing them to create or update endpoints.
- **Receiving data** — Convert the PST values returned by the API to your local timezone for display or processing.
- **Filtering by date** — Search filters referencing date fields (e.g., `dateCreated`, `dateUpdated`) must use PST values to get accurate results.

### Why API Dates May Differ from the FieldRoutes UI

The FieldRoutes web UI and reports convert PST dates to the **office's configured local timezone** before display (accounting for Daylight Saving Time). The API does not. This means a datetime that falls near midnight PST can appear as a *different calendar date* in the UI versus the API response.

### Example

```
// API response — date returned in PST
{
  "noteID": "159885",
  "date": "2025-02-20 22:00:00"   // 10:00 PM PST on Feb 20
}

// FieldRoutes UI report (office in Eastern time, UTC-5)
// 10:00 PM PST = 1:00 AM EST → displays as Feb 21
"2/21/2025"
```

The same record shows **Feb 20** in the API and **Feb 21** in the report — both are correct; the difference is purely timezone conversion.

### Getting the Office Timezone

To align API dates with what the UI shows, retrieve the office's configured timezone and apply the conversion in your code:

```
POST /api/office/search
Content-Type: application/json

{
  "officeIDs": [4],
  "includeData": 1
}

// Response includes:
{
  "timeZone": "America/Denver"   // IANA timezone code
}
```

Use the `timeZone` IANA code (e.g., `America/Denver`, `America/New_York`) with your language's timezone library to convert PST API dates to the office's local time.

**Important**
    Failing to account for the PST timezone can result in missing records when filtering by date ranges, or creating records with incorrect timestamps. Any datetime field that falls near midnight PST will potentially show a different calendar date between the API and the UI.
  

## 9. Search Filter Operators

Search endpoints accept filters on most fields. A filter can be a simple value (implying `=`) or an object with an `operator` and `value` for more advanced filtering.

### Simple Filter (equals)

```
{
  "status": 1                // equivalent to status = 1
}
```

### Advanced Filter (operator + value)

```
{
  "customerIDs": {
    "operator": ">",
    "value": 12345
  }
}
```

### Available Operators

| Operator | Description | Example Value |
| --- | --- | --- |
| `=` | Equal to (default when no operator specified) | `5` |
| `!=` | Not equal to | `5` |
| `&gt;` | Greater than | `1000` |
| `&lt;` | Less than | `100` |
| `&gt;=` | Greater than or equal to | `500` |
| `&lt;=` | Less than or equal to | `1000` |
| `BETWEEN` | Between two values (inclusive) | `[100, 500]` |
| `IN` | Matches any value in a list | `[1, 2, 3]` |
| `NOT IN` | Does not match any value in a list | `[1, 2, 3]` |
| `LIKE` | Pattern matching (use `%` as wildcard) | `"%pest%"` |
| `STARTSWITH` | Matches values beginning with the string | `"Aust"` |
| `ENDSWITH` | Matches values ending with the string | `"ville"` |
| `CONTAINS` | Matches values containing the string | `"route"` |

### Examples

```
## BETWEEN — date range
{
  "dateCreated": {
    "operator": "BETWEEN",
    "value": ["2026-01-01", "2026-03-31"]
  }
}

## IN — multiple specific values
{
  "officeIDs": [2, 3, 6],
  "serviceTypeID": {
    "operator": "IN",
    "value": [10, 20, 30]
  }
}

## STARTSWITH — string prefix match
{
  "lname": {
    "operator": "STARTSWITH",
    "value": "Smi"
  }
}
```

## 10. Response Format

All API responses are returned as **JSON** and share a consistent envelope structure.

### Standard Response Fields

| Field | Type | Description |
| --- | --- | --- |
| `success` | bool | `true` if the request succeeded, `false` otherwise. |
| `endpoint` | string | The endpoint that was accessed (e.g., `"customers"`). |
| `requestAction` | string | The action that was performed (e.g., `"search"`). |
| `processingTime` | string | How long the request took to process (e.g., `"123 milliseconds"`). |
| `count` | int | The number of records returned. |
| `tokenUsage` | object | Current usage counters for your API key (reads/writes today and in the last minute). |
| `tokenLimits` | object | The rate limits configured for your API key. |
| `requestAPIKeyType` | string | Either `"standard"` or `"global"`, indicating the key type used. |
| `ignoredParams` | array | Lists any parameters sent in the request that were not recognized by the endpoint. |

### Example — Successful Search Response

```
{
  "success": true,
  "endpoint": "customers",
  "requestAction": "search",
  "processingTime": "87 milliseconds",
  "count": 2,
  "customerIDs": [101, 102],
  "tokenUsage": { /* ... */ },
  "tokenLimits": { /* ... */ },
  "requestAPIKeyType": "standard"
}
```

## 11. Accepted Content Types

The API accepts request bodies in the following formats:

| Content-Type | Description |
| --- | --- |
| `application/json` | JSON-encoded request body. **Recommended.** |
| `application/x-www-form-urlencoded` | Standard form-encoded data. |
| `application/xml` | XML-encoded request body. |

Regardless of the request content type, **all responses are returned as JSON**.

**Recommendation**
    Use `application/json` for all requests. It is the most widely supported format and produces the most predictable behavior with complex filter structures.
  

## 12. Error Handling

When a request fails, the response will have `"success": false` along with an `errorMessage` describing the issue.

### Error Response Structure

```
{
  "success": false,
  "errorMessage": "Human-readable description of the error.",
  "endpoint": "customers",
  "requestAction": "create"
}
```

### Common HTTP Status Codes

| Status | Meaning | What to Do |
| --- | --- | --- |
| `200` | Success | Request completed. Check `success` field for result. |
| `400` | Bad Request | A required parameter is missing or has an invalid value. Review the `errorMessage`. |
| `401` | Unauthorized | The `authenticationKey` and/or `authenticationToken` was not sent. Include both on every request. |
| `403` | Forbidden | Credentials were sent but are invalid or expired, or the key does not have access to this endpoint or action. Check the `errorMessage` for which one. |
| `429` | Rate Limit Exceeded | Wait for the current rate limit window to reset, then retry. |
| `500` | Internal Server Error | An unexpected error occurred. Contact FieldRoutes support. |

**Authentication failures always return a real status code**
    A failed authentication returns HTTP `401` or `403` even if you don't send `httpStatusCodes=1`. If your integration only checks the `success` field on HTTP 200 responses, update it to handle these status codes too.
  **Tip**
    Check the `ignoredParams` field in every response. If it is not empty, you may have misspelled a parameter name, which could lead to unexpected results. The 1,000-row limit on returned records always applies.
