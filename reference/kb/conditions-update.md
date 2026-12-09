---
title: "Update"
slug: "conditions-update"
updated: 2026-10-16T22:29:59Z
published: 2026-10-16T22:29:59Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/conditions-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 7. Update

POST
    /api/condition/update

Updates fields on an existing condition. Only the fields you send are modified — all other fields are preserved. The `customerID` and `appointmentAdded` of an existing condition cannot be changed.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `conditionID` | int | Yes | Primary key of the condition to update. |
| `conditionTypeID` | int | No | New condition type. Must belong to your office. |
| `description` | string | No | New short description. |
| `structureID` | int | No | New structure association. The structure must belong to the condition's existing `customerID`. |
| `locationID` | int | No | New location within the structure. |
| `severity` | int | No | Severity: `0`, `1`, or `2`. |
| `recommendation` | string | No | Updated recommended action. |
| `responsibleParty` | int | No | Responsible party: `-1`, `0`, or `1`. |
| `details` | string | No | Updated extended details. |
| `correctiveAction` | string | No | Actual action taken. Typically set together with `resolved=1`. |
| `note` | string | No | Updated internal note. |
| `resolved` | int | No | `0` = Open, `1` = Resolved. Setting `1` auto-stamps `dateResolved` (server time) and copies `appointmentAdded` into `appointmentResolved`. Setting `0` clears `dateResolved`, `appointmentResolved`, and `correctiveAction`. |

**Resolution Is Idempotent But Overwriting**
    Re-setting `resolved=1` on an already-resolved condition will refresh `dateResolved` to the current server time and reset `appointmentResolved` to the condition's `appointmentAdded`. If you need to preserve the original resolution timestamp or appointment, avoid sending `resolved` on subsequent updates.
  

### Response

```
{
  "success": true,
  "result":  1001   // conditionID of the updated record
}
```
