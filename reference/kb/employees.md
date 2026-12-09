---
title: "Employees"
slug: "employees"
updated: 2026-10-16T22:29:12Z
published: 2026-10-16T22:29:12Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/employees"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Employees

FR
    FieldRoutes

# Employees API Reference

Search, retrieve, create, update, dealias, and reset passwords for employee records.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Employees API provides programmatic access to employee records within FieldRoutes. Employees represent office staff, field technicians, and sales representatives who interact with the system. Each employee belongs to a specific office and can be assigned teams, skills, access-control profiles, route start/end locations, and commission structures.

Common use-cases include:

- Synchronizing employee rosters between FieldRoutes and external HR or payroll systems.
- Looking up technician availability and skills when building custom scheduling integrations.
- Resolving roaming-rep aliases across offices to consolidate reporting for multi-office employees.
- Provisioning new employee accounts with proper access-control profiles and team assignments.
- Triggering password-reset flows via email or SMS for employee self-service portals.

**Tip**
    Use the `includeData=1` parameter on search to retrieve full employee records in a single call, avoiding a separate getData round-trip. Results are limited to 1,000 records per request.
  **Roaming Reps**
    Employees that operate across multiple offices use the "roaming rep" system. A roaming master account is linked to satellite accounts in each office. When creating or updating a roaming rep, a valid username and password are always required. Use the `dealias` endpoint to discover all linked employee IDs for a given roaming rep.
  **Deactivated Offices and Negative `officeID`**
    An employee's `officeID` is negated when its office is deactivated (for example, office `5` becomes `-5`) and is restored to a positive value if the office is reactivated. A negative `officeID` therefore indicates the employee belongs to a deactivated office.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/employee/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/employee/search HTTP/1.1
Host: mycompany.fieldroutes.com
Content-Type: application/json

{
  "authenticationToken": "YOUR_AUTH_TOKEN",
  "authenticationKey": "YOUR_AUTH_KEY",
  ...
}
```

**Security Note**
    Never expose your API credentials in client-side code or public repositories. Rotate keys immediately if they are compromised.
  

## 3. Data Model

The following fields are returned in full Employee records when using `getData` or `search` with `includeData=1`.

| Field | Type | Description |
| --- | --- | --- |
| `employeeID` | int | Unique primary key for the employee record. |
| `officeID` | int | The FieldRoutes office this employee belongs to. A negative value indicates the employee's office has been deactivated. |
| `active` | int | Account status. `0` = Inactive, `1` = Active. |
| `fname` | string | Employee's first name. |
| `lname` | string | Employee's last name. |
| `initials` | string | Employee's name initials. User-defined to handle duplicates. |
| `nickname` | string | Employee's nickname. |
| `type` | int | Employee type. `0`: Office Staff, `1`: Technician, `2`: Sales Rep. |
| `phone` | string | Phone number. |
| `email` | string | Email address. |
| `username` | string | Login username for this employee. |
| `experience` | int | Years of experience. Typically used to distinguish rookies from veteran sales reps. |
| `skills` | object | Key-value map of `skillID` to `skillDescription` for skills associated with the employee (technicians). |
| `pic` | string | Filename / URL of the employee's profile image on S3. |
| `linkedEmployeeIDs` | int | The master roaming-rep account ID. Used to link employee records across offices for consolidated reporting. |
| `employeeLink` | string | External employee link identifier, used for cross-system references. |
| `licenseNumber` | string | Employee's license number. Falls back to the license table if the employee field is empty. |
| `supervisorID` | int | The `employeeID` of this employee's supervisor. |
| `roamingRep` | int | The master `employeeID` if this employee is a roaming rep linked across offices. `0` if the account cannot roam. |
| `regionalManagerOfficeIDs` | string | Comma-separated list of office IDs this employee is a regional manager of. |
| `lastLogin` | datetime | Date and time of the employee's last login. |
| `teamIDs` | array | Array of team IDs the employee belongs to. |
| `primaryTeam` | int | The employee's primary team ID. `0` if not assigned to any team. |
| `accessControlProfileID` | int | Access-control profile ID assigned to this employee. `0` = custom profile. |
| `accessControlProfileDescription` | string | Human-readable name of the assigned access-control profile (appended by getData). |
| `startAddress` | string | Route starting address. |
| `startCity` | string | Route starting city. |
| `startState` | string | Route starting state. |
| `startZip` | string | Route starting ZIP code. |
| `startLat` | double | Route starting latitude (geocoded). |
| `startLng` | double | Route starting longitude (geocoded). |
| `endAddress` | string | Route ending address. |
| `endCity` | string | Route ending city. |
| `endState` | string | Route ending state. |
| `endZip` | string | Route ending ZIP code. |
| `endLat` | double | Route ending latitude (geocoded). |
| `endLng` | double | Route ending longitude (geocoded). |
| `dateUpdated` | date | Date the employee record was last updated. |
| `twoFactorRequired` | int | Whether two-factor authentication is required. `0`: not required, `1`: required. |
| `twoFactorConfigDueDate` | datetime | Deadline for the employee to configure two-factor authentication. A past date forces configuration on next login. |
| `commissionRate` | double | Flat commission rate stored directly on the employee record, independent of any tiered `commissionRatesByRange` configuration. |
| `salesCommissionRate` | double | Flat sales-side commission rate stored directly on the employee record. |
| `serviceCommissionRate` | double | Flat service-side commission rate stored directly on the employee record. |
| `scheduleCommissionRate` | double | Flat schedule-side commission rate stored directly on the employee record. |

### Commission Data (optional)

When `includeCommissionData=1` is passed to `getData`, each employee record includes a nested `commissionRates` array with the following fields:

**Overlap with Top-Level Fields**
    The `commissionRate`, `employeeSalesCommissionRate`, `serviceCommissionRate`, and `scheduleCommissionRate` fields below are the same employee-level values as `commissionRate`/`salesCommissionRate`/`serviceCommissionRate`/`scheduleCommissionRate` in the main table above — they're echoed onto every tier row here for convenience so you don't need a separate lookup. `employeeSalesCommissionRate` here and `salesCommissionRate` above are the same underlying value under two different names.
  

| Field | Type | Description |
| --- | --- | --- |
| `commissionRateID` | int | Primary key of the commission rate record. |
| `employeeID` | int | The employee this rate belongs to. |
| `commissionTypeDescription` | string | Description of the commission type. |
| `rateType` | string | Rate type: `flat` or `percentage`. |
| `salesCommission` | string | The commission amount (flat) or rate (percentage) depending on `rateType`. |
| `effectiveStartDate` | date | Start date for this commission rate. |
| `effectiveEndDate` | date | End date for this commission rate. |
| `profileDescription` | string | Name of the commission profile, if assigned via a profile. |
| `tierType` | string | Tiered commission tier type. |
| `startQuantity` | int | Tier start quantity. |
| `endQuantity` | int | Tier end quantity. |
| `serviceTypeIDs` | array | Service type IDs this commission rate applies to. |
| `commissionRate` | string | Employee-level commission rate (legacy field). |
| `employeeSalesCommissionRate` | string | Employee-level sales commission rate (legacy field). |
| `serviceCommissionRate` | string | Employee-level service commission rate (legacy field). |
| `scheduleCommissionRate` | string | Employee-level schedule commission rate (legacy field). |

**Commission Profile Precedence**
    If an employee is assigned a Commission Rate Profile, the profile-based rates take precedence over any directly assigned rates. Direct rates for that employee are excluded from the response.
  

## 10. Error Handling

All error responses share a consistent envelope:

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
  "requestAction": "reset",
  "endpoint": "employee",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the employeeID of the affected record
  "propertyName": "result"
}}
```

### Common Error Scenarios

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint or modify two-factor settings. |
| `400` | A required parameter is missing or has an invalid value. |
| `404` | Employee not found or does not belong to the office associated with the API key. |
| `409` | Conflict: username already taken, or a roaming-rep for this master already exists in the office. |
| `500` | Internal server error — contact FieldRoutes support. |

### Employee-Specific Error Messages

| Error Message | Cause |
| --- | --- |
| `Can not create/update a System Admin employee from API!` | Attempted to set `systemUser=1` on create or update. |
| `First name cannot be empty.` | `fname` was provided but is empty or whitespace. |
| `Last name cannot be empty.` | `lname` was provided but is empty or whitespace. |
| `A roaming rep must have a valid username and password.` | A roaming-rep or roaming-master was specified without providing credentials. |
| `The roaming rep sent does not link to a roaming master account.` | The `roamingRep` ID could not be resolved to a valid master account. |
| `The roaming master specified already has a user for this office!` | A roaming-rep satellite already exists in this office for the specified master. |
| `Username Invalid. Please choose a username at least N characters in length.` | Username is shorter than the minimum required length. |
| `Username taken.` | The requested username is already in use by another employee. |
| `Password invalid. Must be at least 12 characters...` | Password does not meet complexity requirements. |
| `Access Control Profile does not exist for this office.` | The specified `accessControlProfileID` is not valid for the current office. |
| `You have specified a starting/ending location too far away from the office.` | Geocoded address is outside the office radius and `ignoreOfficeRadius` was not set. |
| `Employee does not belong to the office key in use.` | Attempted to update or reset an employee outside the API key's office scope. |
| `Skills [X,Y] are not a valid skillIDs` | One or more skill IDs in `employeeSkills` do not exist in the system. |
| `You do not have permission to set two factor authentication.` | The API session lacks `twoFactorSettings` access control. |

## 11. Full Examples

### Search for Active Technicians

```
## Request
POST /api/employee/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "includeData": 1,
  "includeCommissionData": 1
}

## Response
{
  "params": {
    "endpoint": "employee",
    "action": "search",
    "includeData": 1,
    "includeCommissionData": 1,
    "authenticationToken": "YOUR_AUTHENTICATION_TOKEN",
    "authenticationKey": "YOUR_AUTHENTICATION_KEY"
  },
  "tokenUsage": {
    "requestsReadToday": "2",
    "0": "0"
  },
  "tokenLimits": {
    "limitReadRequestsPerMinute": 400,
    "limitReadRequestsPerDay": 50000,
    "limitWriteRequestsPerMinute": 400,
    "limitWriteRequestsPerDay": 50000
  },
  "requestAPIKeyType": "global",
  "requestAction": "search",
  "endpoint": "employee",
  "success": true,
  "ignoredParams": [
    "includeCommissionData"
  ],
  "idName": "employeeIDs",
  "processingTime": "156 milliseconds",
  "count": 226,
  "employeeIDs": [
    10,
    325,
    /* ... 224 more items ... */
  ],
  "propertyName": "employeeIDs",
  "employeeIDsNoDataExported": [],
  "employees": [
    {
      "employeeID": "6766",
      "officeID": "1",
      "active": "1",
      "fname": "Diego",
      "lname": "Agredo",
      "initials": "DA",
      "nickname": "",
      "type": "0",
      "phone": "",
      "email": "",
      "username": "",
      "experience": "1",
      "pic": null,
      "linkedEmployeeIDs": "6299",
      "employeeLink": "",
      "licenseNumber": null,
      "supervisorID": "-1",
      "roamingRep": "6299",
      "regionalManagerOfficeIDs": null,
      "lastLogin": "2025-07-31 11:31:48",
      "teamIDs": [],
      "primaryTeam": "0",
      "accessControlProfileID": "54",
      "startAddress": "5245 Old Dowd Rd Unit 4",
      "startCity": "Charlotte",
      "startState": "NC",
      "startZip": "28208",
      "startLat": "35.228",
      "startLng": "-80.926",
      "endAddress": "5245 Old Dowd Rd Unit 4",
      "endCity": "Charlotte",
      "endState": "NC",
      "endZip": "28208",
      "endLat": "35.228",
      "endLng": "-80.926",
      "dateUpdated": "2025-07-31 11:31:48",
      "twoFactorRequired": "0",
      "twoFactorConfigDueDate": null,
      "skills": [],
      "accessControl": [],
      "accessControlProfileDescription": null,
      "commissionRates": []
    },
    {
      "employeeID": "8004",
      "officeID": "1",
      "active": "1",
      "fname": "Grayson ",
      "lname": "Alana",
      "initials": "GA",
      "nickname": "",
      "type": "2",
      "phone": "",
      "email": "",
      "username": "Grayson.Alana.Raleigh",
      "experience": "1",
      "pic": null,
      "linkedEmployeeIDs": "0",
      "employeeLink": "",
      "licenseNumber": null,
      "supervisorID": "-1",
      "roamingRep": "0",
      "regionalManagerOfficeIDs": null,
      "lastLogin": "2025-10-12 14:25:04",
      "teamIDs": [
        "112"
      ],
      "primaryTeam": "112",
      "accessControlProfileID": "3",
      "startAddress": "744 Merritt Capital Dr Unit 102",
      "startCity": "Wake Forest",
      "startState": "NC",
      "startZip": "27587",
      "startLat": "35.93",
      "startLng": "-78.53",
      "endAddress": "744 Merritt Capital Dr Unit 102",
      "endCity": "Wake Forest",
      "endState": "NC",
      "endZip": "27587",
      "endLat": "35.93",
      "endLng": "-78.53",
      "dateUpdated": "2025-10-27 10:42:46",
      "twoFactorRequired": "0",
      "twoFactorConfigDueDate": null,
      "skills": [],
      "accessControl": [],
      "accessControlProfileDescription": null,
      "commissionRates": []
    },
    /* ... 224 more items ... */
  ],
  "propertyNameData": "employees"
}
```

### Create a New Technician

```
## Request
POST /api/employee/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "fname": "Kate",
  "lname": "Johnson",
  "officeID": 1,
  "dataLink": {
    "dataLinkAlias": "c5618fe2-64f5-4ae3-9256-574b58728a3f",
    "dataLink": {
      "timeMark": "2026-04-01 16:53:58"
    }
  }
}

## Response
{
  "params": {
    "endpoint": "employee",
    "action": "create",
    "fname": "Kate",
    "lname": "Johnson",
    "officeID": 1,
    "dataLink": {
      "dataLinkAlias": "c5618fe2-64f5-4ae3-9256-574b58728a3f",
      "dataLink": {
        "timeMark": "2026-04-01 16:53:58"
      }
    },
    "authenticationToken": "YOUR_AUTHENTICATION_TOKEN",
    "authenticationKey": "YOUR_AUTHENTICATION_KEY"
  },
  "tokenUsage": {
    "requestsReadToday": "2",
    "0": "0"
  },
  "tokenLimits": {
    "limitReadRequestsPerMinute": 400,
    "limitReadRequestsPerDay": 50000,
    "limitWriteRequestsPerMinute": 400,
    "limitWriteRequestsPerDay": 50000
  },
  "requestAPIKeyType": "global",
  "requestAction": "create",
  "endpoint": "employee",
  "success": true,
  "ignoredParams": [],
  "processingTime": "380 milliseconds",
  "count": 1,
  "result": "8373",
  "propertyName": "result"
}
```

### Update an Employee's Team and Status

```
## Request
POST /api/employee/update HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "employeeID": 8373,
  "dataLink": {
    "dataLink": {
      "data": "28w16gqwepkj"
    }
  }
}

## Response
{
  "params": {
    "endpoint": "employee",
    "action": "update",
    "employeeID": 8373,
    "dataLink": {
      "dataLink": {
        "data": "28w16gqwepkj"
      }
    },
    "authenticationToken": "YOUR_AUTHENTICATION_TOKEN",
    "authenticationKey": "YOUR_AUTHENTICATION_KEY"
  },
  "tokenUsage": {
    "requestsReadToday": "2",
    "0": "0"
  },
  "tokenLimits": {
    "limitReadRequestsPerMinute": 400,
    "limitReadRequestsPerDay": 50000,
    "limitWriteRequestsPerMinute": 400,
    "limitWriteRequestsPerDay": 50000
  },
  "requestAPIKeyType": "global",
  "requestAction": "update",
  "endpoint": "employee",
  "success": true,
  "ignoredParams": [],
  "processingTime": "184 milliseconds",
  "count": 1,
  "result": "8373",
  "propertyName": "result"
}
```

### Get Employee Data with Commission Rates

```
## Request
POST /api/employee/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "employeeIDs": [
    10
  ]
}

## Response
{
  "params": {
    "endpoint": "employee",
    "action": "get",
    "employeeIDs": [
      10
    ],
    "authenticationToken": "YOUR_AUTHENTICATION_TOKEN",
    "authenticationKey": "YOUR_AUTHENTICATION_KEY"
  },
  "tokenUsage": {
    "requestsReadToday": "2",
    "0": "0"
  },
  "tokenLimits": {
    "limitReadRequestsPerMinute": 400,
    "limitReadRequestsPerDay": 50000,
    "limitWriteRequestsPerMinute": 400,
    "limitWriteRequestsPerDay": 50000
  },
  "requestAPIKeyType": "global",
  "requestAction": "get",
  "endpoint": "employee",
  "success": true,
  "ignoredParams": [],
  "processingTime": "105 milliseconds",
  "count": 1,
  "employees": [
    {
      "employeeID": "10",
      "officeID": "1",
      "active": "1",
      "fname": "Spenser",
      "lname": "Morgan",
      "initials": "SAM",
      "nickname": "",
      "type": "2",
      "phone": "",
      "email": "",
      "username": "500sale",
      "experience": "4",
      "pic": "proforce8810735693.jpg",
      "linkedEmployeeIDs": "10",
      "employeeLink": "",
      "licenseNumber": null,
      "supervisorID": "-1",
      "roamingRep": "10",
      "regionalManagerOfficeIDs": "-1,1,2",
      "lastLogin": "2024-07-22 09:23:15",
      "teamIDs": [],
      "primaryTeam": "0",
      "accessControlProfileID": "3",
      "startAddress": "4501 Preslyn Drive",
      "startCity": "Raleigh",
      "startState": "NC",
      "startZip": "27616",
      "startLat": "35.894",
      "startLng": "-78.57",
      "endAddress": "4501 Preslyn Drive",
      "endCity": "Raleigh",
      "endState": "NC",
      "endZip": "27616",
      "endLat": "35.894",
      "endLng": "-78.57",
      "dateUpdated": "2025-08-04 14:51:52",
      "twoFactorRequired": "0",
      "twoFactorConfigDueDate": null,
      "skills": [],
      "accessControl": [],
      "accessControlProfileDescription": null
    }
  ],
  "propertyName": "employees"
}
```

### Dealias a Roaming Rep Across Offices

```
## Request
POST /api/employee/dealias HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "employeeID": "101",
  "useBothKeys": "1"
}

## Response
{
  "params": { /* echoed request parameters */ },
  "tokenUsage": { "requestsReadToday": "1", ... },
  "tokenLimits": {
    "limitReadRequestsPerMinute": 60,
    "limitReadRequestsPerDay": 3000,
    "limitWriteRequestsPerMinute": 60,
    "limitWriteRequestsPerDay": 3000
  },
  "requestAction": "dealias",
  "endpoint": "employee",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the employeeID of the affected record
  "propertyName": "result"
}}
```

### Reset Employee Password via SMS

```
## Request
POST /api/employee/reset HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "employeeID": "205",
  "sendSMS": "1"
}

## Response
{
  "params": { /* echoed request parameters */ },
  "tokenUsage": { "requestsReadToday": "1", ... },
  "tokenLimits": {
    "limitReadRequestsPerMinute": 60,
    "limitReadRequestsPerDay": 3000,
    "limitWriteRequestsPerMinute": 60,
    "limitWriteRequestsPerDay": 3000
  },
  "requestAction": "reset",
  "endpoint": "employee",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the employeeID of the affected record
  "propertyName": "result"
}}
```
