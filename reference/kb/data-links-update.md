---
title: "Update"
slug: "data-links-update"
updated: 2026-10-16T22:30:01Z
published: 2026-10-16T22:30:01Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/data-links-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 7. Update

POST
    /api/dataLink/update

Modifies an existing data link record. You can identify the target record in three ways: by `dataLinkID`, by `dataLinkType` + `dataLinkKey`, or by `dataLinkType` + `dataLinkAlias`. Only the fields you include will be updated; omitted fields retain their current values.

**Upsert Behavior**
    If you identify the record by `dataLinkType` + `dataLinkKey` (or `dataLinkAlias`) and no matching record is found, the endpoint automatically falls through to **create** a new data link instead of returning an error. This makes the update endpoint useful as an upsert operation.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `dataLinkID` | int | Cond. | Primary key of the data link to update. If provided, `dataLinkType`, `dataLinkKey`, and `dataLinkAlias` are not required for identification. Must belong to the authenticated office. |
| `dataLinkType` | string | Cond. | Required when `dataLinkID` is not provided. Used with `dataLinkKey` or `dataLinkAlias` to locate the record. Must be a valid API model name; `customerFlag` is disallowed. |
| `dataLinkKey` | int | Cond. | FieldRoutes entity primary key. Used with `dataLinkType` to locate the record when `dataLinkID` is not provided. Either `dataLinkKey` or `dataLinkAlias` must be supplied when `dataLinkID` is absent. |
| `dataLinkAlias` | string | No | External identifier. Used with `dataLinkType` to locate the record when `dataLinkID` and `dataLinkKey` are not provided. If changed, the new alias must be unique within the `dataLinkType`. |
| `dataLink` | text (JSON) | No | Updated JSON data payload. Replaces the existing value entirely. |
| `officeID` | int | No | Updated office ID. Defaults to current value. |

### Identification Priority

The endpoint resolves the target record using this priority:

1. If `dataLinkID` is provided, use it directly (validated against office ownership).
2. If `dataLinkID` is absent but `dataLinkType` + `dataLinkKey` are provided, look up the `dataLinkID` by key.
3. If `dataLinkID` and `dataLinkKey` are absent but `dataLinkType` + `dataLinkAlias` are provided, look up the `dataLinkID` by alias.
4. If no matching record is found in steps 2 or 3, the request is forwarded to the **create** action (upsert).

### Validation Rules

| Rule | Error Message |
| --- | --- |
| `dataLinkID` does not belong to the authenticated office | `dataLinkID &lt;id&gt; does not belong to office &lt;officeID&gt;.` |
| `dataLinkType` is `customerFlag` | `Customer Flags can't create a dataLink` |
| `dataLinkType` is missing when `dataLinkID` is not provided | `dataLinkType is required` |
| Neither `dataLinkKey` nor `dataLinkAlias` is provided (and no `dataLinkID`) | `dataLinkKey or a dataLinkAlias is required` |
| `dataLinkType` is not a recognized API model | `dataLinkType &lt;value&gt; is not a valid model.` |
| Changed `dataLinkAlias` already exists for a different record of the same type | `The Alias &lt;alias&gt; already exists for the &lt;type&gt; model` |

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
  "requestAction": "update",
  "endpoint": "dataLink",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the dataLinkID of the affected record
  "propertyName": "result"
}}
```
