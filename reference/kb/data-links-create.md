---
title: "Create"
slug: "data-links-create"
updated: 2026-10-16T22:30:01Z
published: 2026-10-16T22:30:01Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/data-links-create"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create

## 6. Create

POST
    /api/dataLink/create

Creates a new data link record that maps a FieldRoutes entity to an external identifier. The `officeID` is automatically set to the office associated with your API credentials. Returns the newly created `dataLinkID`.

**Bulk Rate Limit**
    This endpoint supports up to **100 records per bulk request**.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `dataLinkType` | string | Yes | The FieldRoutes model type to link (e.g., `customer`, `ticket`, `subscription`). Must be a valid API model name. The `customerFlag` type is explicitly disallowed. |
| `dataLinkKey` | int | Yes | The FieldRoutes primary key of the entity to link (e.g., a `customerID`, `subscriptionID`, or `ticketID`). Must reference an existing entity. A data link for this `dataLinkType` + `dataLinkKey` combination must not already exist. |
| `dataLinkAlias` | string | No | External system identifier. Must be unique within the given `dataLinkType`. If a record with this alias already exists for the same model type, the request will be rejected with a conflict error. |
| `dataLink` | text (JSON) | No | Arbitrary JSON data object to store alongside the link. Example: `{"timestamp":"2026-04-01","source":"crm"}`. Stored as a JSON-encoded string. |
| `officeID` | int | No | Defaults to the office associated with your API credentials. Generally should not be overridden. |

### Validation Rules

| Rule | Error Message |
| --- | --- |
| `dataLinkType` is missing or empty | `dataLinkType is required` |
| `dataLinkType` is not a recognized API model | `dataLinkType '&lt;value&gt;' is not a valid model.` |
| `dataLinkType` is `customerFlag` | `Customer Flags can't create a dataLink` |
| `dataLinkKey` is missing when `dataLinkType` is set | `dataLinkKey is required` |
| A record with the same `dataLinkType` + `dataLinkKey` already exists | `Unable to create dataLink item, dataLinkKey and dataLinkType already exists` |
| A record with the same `dataLinkType` + `dataLinkAlias` already exists | `The Alias &lt;alias&gt; already exists for the &lt;type&gt; model` |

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
  "endpoint": "dataLink",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the dataLinkID of the affected record
  "propertyName": "result"
}}
```
