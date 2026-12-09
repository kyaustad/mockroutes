---
title: "Delete"
slug: "notes-delete"
updated: 2026-10-16T22:30:06Z
published: 2026-10-16T22:30:06Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/notes-delete"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Delete

## 8. Delete

POST
    /api/note/delete

Permanently removes a note from a customer account. Both the `customerID` and `contactID` are required to verify ownership before deletion.

**Irreversible**
    Delete operations cannot be undone. Verify the target note and customer before calling this endpoint. Consider updating the note content instead if you need to preserve the audit trail.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `customerID` | int | Yes | Foreign key to the customers table. Must match the customer who owns the note. |
| `contactID` | int | Yes | Primary key of the note to delete (the `noteID`). |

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
  "endpoint": "note",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```
