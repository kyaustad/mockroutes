---
title: "Update"
slug: "contact-types-update"
updated: 2026-10-16T22:29:59Z
published: 2026-10-16T22:29:59Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/contact-types-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 7. Update

POST
    /api/contactType/update

Modifies an existing contact type. Pass only the fields you wish to change along with the required `contactTypeID`. All fields from the create operation are available but optional on update.

**Category Replacement**
    When `categoryIDs` is provided on an update, the existing category assignments are **completely replaced**. All prior assignments are deleted and new ones are created from the supplied array. To retain existing categories, include their IDs in the array alongside any additions.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `contactTypeID` | int | Yes | Primary key of the contact type to update. |
| `contactType` | string | No | Updated name of the contact type. |
| `officeID` | int | No | Updated office assignment. `-1` for global. |
| `visible` | int | No | Updated visibility flag. `1` = visible, `0` = hidden. |
| `categoryIDs` | array<int> | No | Replacement set of category IDs. Existing assignments are deleted and re-created from this array. Each ID is validated against the authenticated office. |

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
  "endpoint": "contactType",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```
