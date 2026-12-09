---
title: "Create"
slug: "notes-create"
updated: 2026-10-16T22:30:06Z
published: 2026-10-16T22:30:06Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/notes-create"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create

## 6. Create

POST
    /api/note/create

Creates a new note on a customer account. Returns the `contactID` (note ID) of the newly created record.

**Bulk Rate Limit**
    This endpoint supports bulk operations with a rate limit of **100 records per request**.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `customerID` | int | Yes | Foreign key to the customers table. The customer this note will be attached to. |
| `date` | datetime | Yes | Date of the note. This is a mutable field and does not have to match the creation timestamp. Format: `YYYY-MM-DD` or `YYYY-MM-DD HH:MM:SS`. |
| `contactType` | int | Yes | Foreign key to the `contactTypes` table. Note types are configured in **Admin > Preferences > Note Types**. |
| `notes` | string | Yes | The note content / comment body. Arbitrary text string. |
| `employeeID` | int | No | Foreign key to the employees table. Identifies who created the note. Defaults to `0` (system/unassigned). |
| `sendTo` | string | No | Customer email address. If provided, the note may trigger an email notification. Defaults to empty string. |
| `showOnInvoice` | bool | No | `1` to display this note on invoices, `0` to hide. Defaults to `0`. |
| `cancellationReason` | int | No | Foreign key to the `cancellationReasons` table. Set this when the note is associated with a cancellation event. Reasons are configured in **Admin > Preferences > Cancellation Reasons**. Defaults to `0`. |
| `showTech` | bool | No | `1` to display this note to technicians on the mobile app. Defaults to `0`. |
| `showCustomer` | bool | No | `1` to display this note to the customer in service notifications and the customer portal. Defaults to `0`. |
| `referenceID` | int | No | Subscription ID this note relates to. Commonly used for cancellation or reinstatement notes. Defaults to `0`. |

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
  "endpoint": "note",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the noteID of the affected record
  "propertyName": "result"
}}
```
