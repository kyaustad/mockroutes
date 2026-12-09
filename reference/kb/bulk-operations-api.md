---
title: "Bulk Operations"
slug: "bulk-operations-api"
updated: 2026-10-29T16:49:54Z
published: 2026-10-29T16:49:54Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/bulk-operations-api"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Bulk Operations

FR
    FieldRoutes

# Bulk Operations Guide

How to create, update, or delete multiple records in a single API request using the `bulkEntities` parameter.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The FieldRoutes API supports **bulk write operations** that allow you to create, update, or delete up to **100 records** in a single HTTP request. Instead of sending one request per record, you wrap multiple objects inside a `bulkEntities` array and the API processes each entity sequentially within one call.

Common use-cases include:

- Updating the service charge on dozens of tickets at once.
- Creating a batch of appointments for a route in one request.
- Bulk-creating notes or data links from an external integration.
- Reducing round-trip latency when syncing records from a third-party system.

**Tip**
    Bulk operations use the same endpoint URLs as single-record operations (e.g., `/api/ticket/update`). The only difference is the presence of the `bulkEntities` array in the request body.
  **Write Operations Only**
    Bulk operations apply to **write actions** only — `create`, `update`, and `delete`. Read operations like `search` and `getData` do not support `bulkEntities`.
  

## 2. How It Works

When the API receives a request containing a `bulkEntities` array, it:

1. **Validates the bulk limit** — confirms the array does not exceed the maximum allowed records for the endpoint (default: 100).
2. **Pre-validates all rows** — checks each entity against the endpoint’s required parameters *before* processing any of them. If any row fails validation, the **entire request is rejected** and no records are modified.
3. **Processes each entity** — iterates over the array and executes the action (create/update/delete) for each row individually.
4. **Collects results** — successful results and errors are tracked separately and returned in the response.

**Strict Pre-Validation**
    All rows are validated up front. If *any* entity has a missing required field or invalid value, the entire bulk request fails immediately with no records written. Fix all validation errors before resubmitting.
  

## 3. Request Format

POST
    /api/{endpoint}/{action}

The request body contains **root-level parameters** (authentication, `officeID`) alongside the `bulkEntities` array. Each object in the array contains the fields for one record.

### Root-Level Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `bulkEntities` | array | Yes | Array of objects, each representing one record to process. Maximum of **100 objects** per request (varies by endpoint). |
| `officeID` | int | Conditional | **Required when using a Global API Key.** Specifies the target office for all records in the batch. Not needed with office-specific keys. |
| `authenticationToken` | string | Yes | Your API authentication token. Can alternatively be sent as an HTTP header. |
| `authenticationKey` | string | Yes | Your API authentication key. Can alternatively be sent as an HTTP header. |

### Entity Object Fields

Each object within the `bulkEntities` array should contain the same fields you would send in a standard single-record request for that endpoint and action. For example, a bulk `ticket/update` request requires `ticketID` plus whatever fields you want to modify.

**Alias Support**
    The parameter name `bulkItems` is also accepted as an alias for `bulkEntities`. Both names work identically, but `bulkEntities` is the preferred convention.
  

## 4. Authentication & Office Context

Bulk requests use the same authentication mechanism as all other API calls — an `authenticationToken` and `authenticationKey` pair, provided either as HTTP headers (recommended) or POST body parameters.

### Global API Keys

A **Global API Key** has access to all offices within your account. When using a global key for bulk write operations, you **must** include `officeID` at the root level of the request body to specify which office the records belong to. This `officeID` applies to *all* entities in the batch — you cannot mix records from different offices in a single bulk request.

```
{
  "officeID": 1,
  "bulkEntities": [
    { "ticketID": 3396, "serviceCharge": "50" },
    { "ticketID": 3397, "serviceCharge": "50" }
  ]
}
```

### Office-Specific API Keys

An **Office-Specific API Key** is already scoped to one or more offices. The `officeID` parameter is optional — if omitted, the API uses the default office associated with your key.

## 5. Limits & Restrictions

### Record Limits per Request

The maximum number of entities in a single `bulkEntities` array depends on the endpoint. The default limit is **100 records**. Some endpoints have lower limits due to the complexity of their operations.

| Endpoint / Action | Max Bulk Records | Notes |
| --- | --- | --- |
| Most endpoints (default) | **100** | Applies to any endpoint that does not explicitly override the limit. |
| `appointment/create` | **100** | Explicitly set to 100. |
| `note/create` | **100** | Explicitly set to 100. |
| `dataLink/create` | **100** | Explicitly set to 100. |
| `payment/create` | **1** | Bulk disabled — payment creation involves gateway processing and must be sent individually. |
| `payment/createRefund` | **1** | Bulk disabled — refunds require individual gateway transactions. |
| `paymentProfile/create` | **1** | Bulk disabled — involves external tokenization and gateway communication. |

**Exceeding the Limit**
    If your `bulkEntities` array contains more objects than the endpoint allows, the API will reject the entire request with the error: *“Too many bulk entities for this endpoint, please send a maximum of {limit}”*

### Rate Limits

Bulk requests count as **write requests** against your API token’s rate limits. A single bulk call containing 7 entities counts as **one write request** for rate-limiting purposes, not seven. Standard rate limits apply:

| Limit Type | Value |
| --- | --- |
| Write requests per minute | **400** |
| Write requests per day | **50,000** |

## 6. Validation Behavior

Bulk operations use **strict pre-validation**. Before any records are written, every entity in the `bulkEntities` array is checked against the endpoint’s required parameters.

### Pre-Validation Phase

- Each entity is validated against the endpoint’s parameter schema (required fields, types, etc.).
- If **any single entity** fails validation, the entire request is aborted — **no records are created or modified**.
- All validation errors are collected and returned in the `errors` array.

### Execution Phase

- After pre-validation succeeds, each entity is processed individually.
- If a single entity fails during execution (e.g., a database constraint), its error is captured and processing **continues** with the remaining entities.
- This means you can have **partial success** — some records succeed while others fail at the execution level.

**Key Distinction**
    Validation failures reject the *entire* batch. Execution failures affect only the individual entity — other entities in the batch still process normally.
  

## 7. Response Format

Bulk responses follow the standard API response envelope with a `result` object containing separate `success` and `errors` arrays.

### Response Fields

| Field | Type | Description |
| --- | --- | --- |
| `success` | bool | Overall request status. `true` if the request was processed (even with partial failures). |
| `endpoint` | string | The endpoint that was called (e.g., `ticket`). |
| `requestAction` | string | The action that was performed (e.g., `update`). |
| `count` | int | Number of successfully processed entities. |
| `processingTime` | string | Total time to process the request (e.g., `"3805 milliseconds"`). |
| `requestAPIKeyType` | string | Type of API key used: `global` or `standard`. |
| `result.success` | array | Array of results for each successfully processed entity. **The values vary by action** — see the [Success Array Values by Action](/apidocs/bulk-operations-api#success-values) table below for details. |
| `result.errors` | array | Array of error messages for entities that failed during execution. Empty when all entities succeed. |
| `tokenUsage` | object | Current API token usage counters. |
| `tokenLimits` | object | Your API token’s rate limit thresholds. |
| `propertyName` | string | Always `"result"` for bulk responses. |

### Success Array Values by Action

The contents of `result.success` depend on which action was called and, in some cases, which endpoint. Each entry in the array corresponds positionally to the entity at the same index in the original `bulkEntities` request.

| Action | Typical Value | Details |
| --- | --- | --- |
| **`create`** | New record ID int | All `create` actions return the **newly created record ID** for each entity (e.g., the new `appointmentID`, `customerID`, `ticketID`, etc.). |
| **`update`** | Varies mixed | Return values differ by endpoint: - **Appointments, Customers, Subscriptions** — return the **record ID** (e.g., `appointmentID`, `customerID`, `subscriptionID`). - **Tickets** — typically return `1` (boolean success) or `true`. - **Other endpoints** — generally return the record ID or a boolean success indicator. Check the individual endpoint documentation for specifics. |
| **`delete`** | Boolean bool | Returns a boolean success indicator for each deleted entity (typically `true` or `1`). |

**Do Not Assume a Fixed Format**
    Always inspect the actual values in `result.success` rather than assuming a consistent type across endpoints. For `create` calls, treat the values as new IDs. For `update` calls, the safest approach is to check whether each value is truthy (non-zero / non-null) to confirm the operation succeeded, since some endpoints return the record ID and others return `1`.
  

## 8. Example – Bulk Update Tickets

This example updates the `serviceCharge` on 7 tickets in a single request using a Global API Key.

### Request

```
## POST /api/ticket/update
## Using a Global API Key — officeID is required at root level

{
  "officeID": 1,
  "bulkEntities": [
    { "ticketID": 3396, "serviceCharge": "50" },
    { "ticketID": 3397, "serviceCharge": "50" },
    { "ticketID": 3398, "serviceCharge": "50" },
    { "ticketID": 3399, "serviceCharge": "50" },
    { "ticketID": 3400, "serviceCharge": "50" },
    { "ticketID": 3401, "serviceCharge": "50" },
    { "ticketID": 3402, "serviceCharge": "50" }
  ]
}
```

### Response

```
{
  "params": {
    "endpoint": "ticket",
    "action": "update",
    "officeID": 1,
    "bulkEntities": [
      { "ticketID": 3396, "serviceCharge": "50" },
      { "ticketID": 3397, "serviceCharge": "50" },
      { "ticketID": 3398, "serviceCharge": "50" },
      { "ticketID": 3399, "serviceCharge": "50" },
      { "ticketID": 3400, "serviceCharge": "50" },
      { "ticketID": 3401, "serviceCharge": "50" },
      { "ticketID": 3402, "serviceCharge": "50" }
    ]
  },
  "tokenUsage": {
    "requestsReadToday": "5",
    "0": "0"
  },
  "tokenLimits": {
    "limitReadRequestsPerMinute": 400,
    "limitReadRequestsPerDay": 50000,
    "limitWriteRequestsPerMinute": 400,
    "limitWriteRequestsPerDay": 50000
  },
  "requestAPIKeyType": "global",
  "requestAction": "update",
  "endpoint": "ticket",
  "success": true,
  "processingTime": "3805 milliseconds",
  "count": 7,
  "result": {
    "success": [1, 1, 1, 1, 1, 1, 1],
    "errors": []
  },
  "propertyName": "result"
}
```

**Reading the Result**
    Each `1` in the `result.success` array indicates a successful update, in the same order as the input `bulkEntities` array. The `count` of `7` confirms all 7 tickets were updated. Note that ticket updates return `1` (boolean success), but other endpoints like **appointments**, **customers**, and **subscriptions** will return the **record ID** instead. See the [Success Array Values by Action](/apidocs/bulk-operations-api#success-values) reference.
  

## 9. Example – Bulk Create Appointments

When using `create` actions in bulk, the `result.success` array contains the newly created record IDs.

### Request

```
## POST /api/appointment/create

{
  "officeID": 1,
  "bulkEntities": [
    {
      "customerID": 500,
      "subscriptionID": 200,
      "date": "2026-05-01",
      "type": 0
    },
    {
      "customerID": 501,
      "subscriptionID": 201,
      "date": "2026-05-01",
      "type": 0
    }
  ]
}
```

### Response

```
{
  "success": true,
  "count": 2,
  "result": {
    "success": [45021, 45022],  // new appointment IDs
    "errors": []
  },
  "processingTime": "1240 milliseconds",
  "propertyName": "result"
}
```

**Create Returns IDs**
    Unlike updates (which may return `1`), all `create` actions return the **newly created record IDs** in the `result.success` array. The IDs appear in the same order as the input entities, so `45021` corresponds to the first entity and `45022` to the second.
  

## 10. Partial Failures & Error Handling

During the execution phase, individual entities can fail without aborting the entire batch. When this happens, you will see entries in both the `success` and `errors` arrays.

### Partial Failure Response Example

```
{
  "success": true,
  "count": 2,
  "result": {
    "success": [1, 1],
    "errors": ["Ticket 9999 not found"]
  },
  "processingTime": "890 milliseconds",
  "propertyName": "result"
}
```

**Checking for Errors**
    Always check `result.errors` even when the top-level `success` is `true`. A non-empty `errors` array means one or more entities failed while others succeeded. Compare `count` against your original batch size to confirm all records were processed.
  

### Validation Failure Response Example

If pre-validation fails, no records are processed and the errors array contains the validation messages:

```
{
  "success": true,
  "count": 0,
  "result": {
    "success": [],
    "errors": [
      "Missing required parameter: ticketID",
      "Missing required parameter: ticketID"
    ]
  },
  "propertyName": "result"
}
```

**All-or-Nothing Validation**
    When pre-validation fails, the `result.success` array will be empty and `count` will be `0`. Fix all validation errors across every entity in your batch and resubmit.
  

## 11. Frequently Asked Questions

1. **What is the maximum number of records I can send in a single bulk request?**

        
        

The default limit is **100 records** per request. Most endpoints use this default. A few endpoints (such as `payment/create` and `paymentProfile/create`) have a limit of **1**, which effectively disables bulk for those actions. If you exceed the limit, the entire request is rejected.
2. **Do I need to include `officeID` in the request?**

        
        

**It depends on your API key type.** If you are using a **Global API Key**, you must include `officeID` at the root level of the request body. This tells the API which office context to use for all entities in the batch. If you are using an **Office-Specific API Key**, the `officeID` is optional since your key is already scoped to specific offices.
3. **Can I mix records from different offices in one bulk request?**

        
        

**No.** The `officeID` is set at the root level and applies to all entities in the batch. All records in a single bulk request must belong to the same office. To process records across multiple offices, send separate requests for each office.
4. **Can I use `bulkItems` instead of `bulkEntities`?**

        
        

Yes. `bulkItems` is supported as a legacy alias for `bulkEntities`. Both parameter names work identically. However, we recommend using `bulkEntities` as it is the preferred and documented name going forward.
5. **What happens if one entity in the batch fails?**

        
        

It depends on *when* the failure occurs:

  - **Validation failure:** The entire batch is rejected. No records are created or modified. All errors are returned in the `result.errors` array.
  - **Execution failure:** Only the failing entity is skipped. All other entities continue to process normally. The error message is added to `result.errors` while successful results appear in `result.success`.
6. **Does a bulk request count as one API call or multiple against my rate limit?**

        
        

A bulk request counts as **one write request** against your rate limit, regardless of how many entities are in the batch. This makes bulk operations significantly more efficient for rate-limited integrations.
7. **Which actions support bulk operations?**

        
        

Bulk is supported on **write actions**: `create`, `update`, and `delete`. Read operations (`search`, `getData`) do not support the `bulkEntities` parameter. Note that some endpoints explicitly disable bulk by setting the limit to 1 (see the [Limits](/apidocs/bulk-operations-api#limits) section).
8. **Why can't I bulk-create payments or payment profiles?**

        
        

Payment and payment profile creation involves communication with external payment gateways (tokenization, charge processing). These operations must be handled individually to ensure proper error handling and transaction integrity with the gateway. The bulk limit for these endpoints is set to **1**.
9. **Do I need to include authentication credentials in each entity?**

        
        

**No.** Authentication parameters (`authenticationToken` and `authenticationKey`) are provided once at the root level of the request (or as HTTP headers). They apply to the entire batch. Do not include them in individual entity objects.
10. **What do the values in `result.success` represent?**

        
        

The values vary by action and endpoint:

  - **`create`** — Always returns the **newly created record IDs** (e.g., `[45021, 45022, 45023]`). This is consistent across all endpoints.
  - **`update`** — **Varies by endpoint.** Some endpoints (appointments, customers, subscriptions) return the **record ID** of the updated entity. Others (like tickets) return `1` or `true` as a boolean success indicator.
  - **`delete`** — Returns a **boolean** success indicator (typically `true` or `1`) for each deleted entity.

The safest way to interpret the array is: for `create`, treat values as new IDs; for `update` and `delete`, treat any truthy (non-zero, non-null) value as a success.
11. **Are field names in the entity objects whitespace-sensitive?**

        
        

**Yes.** Field names must match exactly. For example, `"serviceCharge"` is valid, but `" serviceCharge "` (with leading/trailing spaces) will not be recognized as the correct parameter and will be ignored or cause an error. Ensure your JSON keys have no extra whitespace.
