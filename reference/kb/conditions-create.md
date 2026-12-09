---
title: "Create"
slug: "conditions-create"
updated: 2026-10-16T22:29:59Z
published: 2026-10-16T22:29:59Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/conditions-create"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create

## 6. Create

POST
    /api/condition/create

Creates a new condition for a customer. The condition is stamped with the current server time as `dateFound` and begins in the open state (`resolved=0`).

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `customerID` | int | Yes | The customer this condition is tied to. Must belong to an office associated with your API credentials. |
| `description` | string | Yes | Short description of the condition. |
| `appointmentAdded` | int | Yes | Appointment ID during which the condition was observed. |
| `conditionTypeID` | int | No | Type of condition. Must belong to your office. Defaults to `1`. |
| `structureID` | int | No | Structure where the condition was found. When provided, the structure's `customerID` must match the `customerID` parameter. |
| `locationID` | int | No | Specific location (room/area) within the structure. |
| `severity` | int | No | `0` = Low, `1` = Medium, `2` = High. Defaults to `0`. Allowed values: `0`, `1`, `2`. |
| `recommendation` | string | No | Recommended remedial action. |
| `responsibleParty` | int | No | `-1` = None, `0` = Customer, `1` = Company. Defaults to `0`. Allowed values: `-1`, `0`, `1`. |
| `details` | string | No | Extended details or observation notes. |
| `correctiveAction` | string | No | Action taken leading to resolution. Typically set later via `update` when the condition is resolved. |
| `note` | string | No | Internal note. |
| `conditionTemplateID` | int | No | Reusable condition template. When provided, the template's `conditionTypeID`, `description`, `severity`, `recommendation`, and `responsibleParty` pre-fill the new condition, and the template's recommended services are linked automatically. Any of those fields that you pass explicitly override the template value. |

**Templates Fast-Track Creation**
    If your office uses condition templates, send only `customerID`, `appointmentAdded`, and `conditionTemplateID`. The API fills the rest from the template and auto-attaches the template's recommended services.
  

### Response

```
{
  "params": { /* echoed request parameters */ },
  "requestAction": "create",
  "endpoint": "condition",
  "success": true,
  "count": 1,
  "result": 1001,   // newly created conditionID
  "propertyName": "result"
}
```
