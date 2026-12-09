---
title: "Delete"
slug: "data-links-delete"
updated: 2026-10-16T22:30:01Z
published: 2026-10-16T22:30:01Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/data-links-delete"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Delete

## 8. Delete

POST
    /api/dataLink/delete

Permanently removes a data link record. You can identify the target by `dataLinkID`, or by `dataLinkType` paired with either `dataLinkKey` or `dataLinkAlias`.

**Irreversible**
    Delete operations cannot be undone. The data link record and its stored JSON payload will be permanently removed. Verify the target record before calling this endpoint.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `dataLinkID` | int | Cond. | Primary key of the data link to delete. If provided, `dataLinkKey`, `dataLinkAlias`, and `dataLinkType` are not required. Must belong to the authenticated office. |
| `dataLinkType` | string | Cond. | Required when `dataLinkID` is not provided. Specifies the model type to scope the key/alias lookup. |
| `dataLinkKey` | int | Cond. | Delete by FieldRoutes entity ID. Requires `dataLinkType`. Either this or `dataLinkAlias` must be provided when `dataLinkID` is absent. |
| `dataLinkAlias` | string | Cond. | Delete by external alias. Requires `dataLinkType`. Either this or `dataLinkKey` must be provided when `dataLinkID` is absent. |

### Identification Priority

The endpoint resolves which record to delete using this priority:

1. If `dataLinkID` is provided, delete by primary key (validated against office ownership).
2. If `dataLinkID` is absent but `dataLinkType` + `dataLinkKey` are provided, look up the ID by key, then delete.
3. If `dataLinkID` and `dataLinkKey` are absent but `dataLinkType` + `dataLinkAlias` are provided, look up the ID by alias, then delete.

### Validation Rules

| Rule | Error Message |
| --- | --- |
| `dataLinkID` does not belong to the authenticated office | `dataLinkID &lt;id&gt; does not belong to office &lt;officeID&gt;.` |
| `dataLinkType` is missing when `dataLinkID` is not provided | `dataLinkType is required` |
| Neither `dataLinkKey` nor `dataLinkAlias` is provided (and no `dataLinkID`) | `dataLinkKey or a dataLinkAlias is required` |
| No record found for the given identifiers | `Unable to find record` |
| Delete operation fails at the database level | `Record not found` |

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
  "requestAction": "delete",
  "endpoint": "dataLink",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```
