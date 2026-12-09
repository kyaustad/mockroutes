---
title: "Update"
slug: "notes-update"
updated: 2026-10-16T22:30:06Z
published: 2026-10-16T22:30:06Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/notes-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 7. Update

POST
    /api/note/update

Modifies an existing note. The update reuses the same parameter set as create, but requires additional identifiers and has different required-field rules. Note that `customerID`, `date`, `contactType`, and `showOnInvoice` are always required on update even if you are not changing them.

**Required Fields on Update**
    Unlike typical update endpoints where only changed fields are required, this endpoint requires `customerID`, `date`, `contactType`, and `showOnInvoice` on every update call.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `contactID` | int | Yes | Primary key of the note to update (the `noteID`). |
| `customerID` | int | Yes | Foreign key to the customers table. Must match the customer who owns the note. |
| `date` | datetime | Yes | Date of the note. Format: `YYYY-MM-DD` or `YYYY-MM-DD HH:MM:SS`. |
| `contactType` | int | Yes | Foreign key to the `contactTypes` table (note type). |
| `showOnInvoice` | bool | Yes | `1` to display on invoices, `0` to hide. |
| `notes` | string | No | Updated note content. |
| `employeeID` | int | No | Updated employee association. |
| `sendTo` | string | No | Updated customer email address. |
| `cancellationReason` | int | No | Updated cancellation reason ID. |
| `showTech` | bool | No | Updated technician visibility flag. |
| `showCustomer` | bool | No | Updated customer visibility flag. |
| `referenceID` | int | No | Updated subscription reference. |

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
  "endpoint": "note",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the noteID of the affected record
  "propertyName": "result"
}}
```
