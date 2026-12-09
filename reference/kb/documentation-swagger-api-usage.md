---
title: "API Usage"
slug: "documentation-swagger-api-usage"
updated: 2026-10-16T22:30:03Z
published: 2026-10-16T22:30:03Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/documentation-swagger-api-usage"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# API Usage

## 4. API Usage

POST
    /api/documentation/usage

Returns API request counts for your API keys, grouped by action, key, and day.

### Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `today` | string | No | Send as `"1"` to restrict results to today only. Any other value (or omitting the parameter) returns usage for the trailing 7 days through today. |

### Response Structure

The response is a bare object with a single `apiUsage` key — it does not use the standard envelope (`success`, `tokenUsage`, `tokenLimits`, etc.) that other endpoints return. `apiUsage` is an array with one row per action/API key/day.

| Field | Type | Description |
| --- | --- | --- |
| `apiKeyID` | int | Primary key of the API key that made the requests. |
| `APIKey` | string | First 10 characters of the `authenticationKey`, for identification without exposing the full key. |
| `officeName` | string | Name of the office that owns the key. |
| `action` | string | The endpoint/action that was called, e.g. `customer/search`. |
| `ipLocation` | string | Source IP address of the request. |
| `date` | date | Calendar date the requests were made. |
| `totalRequestsMade` | int | Number of requests to this action, from this key, on this date. |
| `limitReadRequestsPerDay` | int | The key's configured daily read limit. |
| `limitWriteRequestsPerDay` | int | The key's configured daily write limit. |
| `limitReadRequestsPerMinute` | int | The key's configured per-minute read limit. |
| `limitWriteRequestsPerMinute` | int | The key's configured per-minute write limit. |

**Note**
    Only active API keys are included in the results.
