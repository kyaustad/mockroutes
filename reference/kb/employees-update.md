---
title: "Update"
slug: "employees-update"
updated: 2026-10-16T22:30:04Z
published: 2026-10-16T22:30:04Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/employees-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 7. Update

POST
    /api/employee/update

Updates an existing employee record. Accepts the same parameters as `create`, but all fields except `employeeID` are optional. Only the fields you send will be updated.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `employeeID` | int | Yes | Primary key of the employee to update. The employee must belong to an office associated with the current API key. |
| `fname` | string | No | Updated first name. Cannot be set to empty. |
| `lname` | string | No | Updated last name. Cannot be set to empty. |
| `type` | int | No | Employee type. `0`: Office Staff, `1`: Technician, `2`: Sales Rep. |
| `phone` | string | No | Updated phone number. |
| `email` | string | No | Updated email address. |
| `username` | string | No | Updated login username. Must be at least 3 characters and globally unique. |
| `password` | string | No | New password. Must be at least 12 characters and contain an uppercase letter, a lowercase letter, and a number. Password changes are logged. |
| `roamingRep` | int | No | EmployeeID of the master roaming account. |
| `roamingMaster` | int | No | Send as `1` to make this employee a roaming master. |
| `regionalManagers` | array | No | Array of office IDs. Replaces all existing regional-manager assignments. |
| `employeeLink` | string | No | Updated external employee link. |
| `licenseNumber` | string | No | Updated license number. |
| `accessControlProfileID` | int | No | Updated access-control profile ID. Must exist for the current office. |
| `accessControl` | string\|array | No | Custom access-control settings as form-data array or JSON string. |
| `active` | int | No | `0`: Deactivate, `1`: Activate. |
| `primaryTeam` | int | No | Set the primary team. The employee is auto-added to the team if not already a member. Team office must match the employee's office. |
| `supervisorID` | int | No | EmployeeID of the supervisor. Must belong to the same office scope. Send `-1` to unset. |
| `experience` | int | No | Years of experience (max 2 digits). |
| `startAddress` | string | No | Updated route starting address (requires city, state, zip). |
| `startCity` | string | No | Updated route starting city. |
| `startState` | string | No | Updated route starting state. |
| `startZip` | string | No | Updated route starting ZIP. |
| `endAddress` | string | No | Updated route ending address (requires city, state, zip). |
| `endCity` | string | No | Updated route ending city. |
| `endState` | string | No | Updated route ending state. |
| `endZip` | string | No | Updated route ending ZIP. |
| `employeeSkills` | array<int> | No | Array of skill IDs to assign. Replaces existing skills. All IDs must be valid. If not provided, existing skills are preserved. |
| `pic` | string | No | Base64-encoded image (resized to 600x600 JPEG). |
| `ignoreOfficeRadius` | int | No | Send as `1` to bypass start/end address distance validation. |
| `twoFactorRequired` | int | No | Set to `1` to require 2FA. Requires `twoFactorSettings` permission on the API session. |
| `twoFactorConfigDueDate` | datetime | No | Deadline for 2FA configuration. Requires `twoFactorSettings` permission. |
| `nickname` | string | No | Employee's nickname. |
| `removeVisualGrouping` | int | No | Send as `1` to remove all visual routing-border grouping assignments for this employee. |

**Roaming Rep Image Inheritance**
    When an employee's `roamingRep` is changed to a new master account, the employee's profile image is automatically copied from the new master (if the master has one).
  **Two-Factor Permission**
    Setting `twoFactorRequired` or `twoFactorConfigDueDate` requires the `twoFactorSettings` access-control permission on the API session. Requests without this permission will be rejected.
  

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
  "endpoint": "employee",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the employeeID of the affected record
  "propertyName": "result"
}}
```
