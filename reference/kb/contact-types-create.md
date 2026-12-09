---
title: "Create"
slug: "contact-types-create"
updated: 2026-10-16T22:29:59Z
published: 2026-10-16T22:29:59Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/contact-types-create"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create

## 6. Create

POST
    /api/contactType/create

Creates a new contact type to classify notes and different kinds of contact. The `systemNote` field is automatically set to `0` for all API-created records. Optionally assigns the new contact type to one or more categories.

### Request Parameters

| Parameter | Type | Required | Default | Description |
| --- | --- | --- | --- | --- |
| `contactType` | string | Yes | — | Name of the contact type (e.g. "Follow-Up Call", "Complaint"). |
| `officeID` | int | Yes | `-1` | Office this contact type belongs to. Pass `-1` to make it globally available to all offices. |
| `visible` | int | No | `1` | Visibility of the contact type. `1` = visible, `0` = hidden. |
| `categoryIDs` | array<int> | No | `[]` | Array of `contactTypeCategoryID` values to assign this contact type to. Each category ID is validated to ensure it exists and belongs to the authenticated office. |

**Category Validation**
    Each ID in the `categoryIDs` array must reference an existing record in the `contactTypeCategories` table that belongs to one of the authenticated user's offices. If any category ID is invalid or belongs to another office, the request will fail with an error: *"Category {id} does not exists or does not belong to office {officeID}."*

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
  "endpoint": "contactType",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the contactTypeID of the affected record
  "propertyName": "result"
}}
```
