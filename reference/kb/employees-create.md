---
title: "Create"
slug: "employees-create"
updated: 2026-10-16T22:30:04Z
published: 2026-10-16T22:30:04Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/employees-create"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create

## 6. Create

POST
    /api/employee/create

Creates a new employee record. Returns the `employeeID` of the newly created entity. The employee is created in the office associated with the current API session.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `fname` | string | Yes | Employee first name. Cannot be empty. |
| `lname` | string | Yes | Employee last name. Cannot be empty. |
| `type` | int | No | Employee type. `0`: Office Staff, `1`: Technician, `2`: Sales Rep. Allowed values: `[0, 1, 2]`. |
| `phone` | string | No | Employee phone number. |
| `email` | string | No | Employee email address. |
| `username` | string | Conditional | Login username. Required for roaming reps. Must be at least 3 characters and globally unique. |
| `password` | string | Conditional | Login password. Required for roaming reps. Must be at least 12 characters and contain an uppercase letter, a lowercase letter, and a number. |
| `roamingRep` | int | No | EmployeeID of the master roaming account. If a non-master account is provided, the system resolves to the actual master. Requires `username` and `password`. Only one roaming rep per master per office is allowed. |
| `roamingMaster` | int | No | Send as `1` to designate this employee as a roaming master account. Overrides `roamingRep`. Requires `username` and `password`. |
| `regionalManagers` | array | No | Array of office IDs this employee is a regional manager of. Replaces any existing regional-manager assignments. |
| `employeeLink` | string | No | External employee link identifier for cross-system references. |
| `licenseNumber` | string | No | Employee's license number. |
| `accessControlProfileID` | int | No | Access-control profile ID defined in office preferences. `0` represents a custom profile. Must exist for the current office. |
| `accessControl` | string\|array | No | Custom access-control settings. Send as form-data array or as a JSON-encoded string of name/value pairs. |
| `active` | int | No | `0` = Inactive, `1` = Active. Default: `1`. |
| `primaryTeam` | int | No | Set the primary team for the employee. If the employee is not on this team, they will be added automatically. The team's office must match the employee's office. |
| `supervisorID` | int | No | EmployeeID of the supervisor for this employee. |
| `experience` | int | No | Years of experience (max 2 digits). |
| `startAddress` | string | No | Route starting address. Must be provided with `startCity`, `startState`, and `startZip` for geocoding. |
| `startCity` | string | No | Route starting city. |
| `startState` | string | No | Route starting state. |
| `startZip` | string | No | Route starting ZIP code. |
| `endAddress` | string | No | Route ending address. Must be provided with `endCity`, `endState`, and `endZip` for geocoding. |
| `endCity` | string | No | Route ending city. |
| `endState` | string | No | Route ending state. |
| `endZip` | string | No | Route ending ZIP code. |
| `employeeSkills` | array<int> | No | Array of skill IDs to assign to the employee. Each skill ID must be valid in the system. |
| `pic` | string | No | Base64-encoded image data. The image will be resized to 600x600 pixels and uploaded to S3 as a JPEG. |
| `ignoreOfficeRadius` | int | No | Send as `1` to bypass the geographic validation that ensures start/end addresses are within a reasonable distance from the office location. |
| `twoFactorRequired` | int | No | Send as `1` to require two-factor authentication for this employee. |
| `twoFactorConfigDueDate` | datetime | No | Deadline for the employee to configure 2FA. Set a past date to force configuration on the next login. |
| `nickname` | string | No | Employee's nickname. |

**System Admin Restriction**
    Employees with the `systemUser` flag set to `1` cannot be created or updated via the API. Attempting to do so will return an error.
  **Address Geocoding**
    When providing start or end addresses, all four fields (address, city, state, zip) must be sent together. The address is geocoded to lat/lng coordinates, and the resulting location must be within a configurable radius of the office unless `ignoreOfficeRadius=1` is specified.
  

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
  "endpoint": "employee",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the employeeID of the affected record
  "propertyName": "result"
}}
```
