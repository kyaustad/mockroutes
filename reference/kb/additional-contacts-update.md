---
title: "Update"
slug: "additional-contacts-update"
updated: 2026-10-16T22:29:56Z
published: 2026-10-16T22:29:56Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/additional-contacts-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 7. Update

POST
    /api/additionalContact/update

Updates an existing additional contact record. Only the fields supplied are modified; omitted fields are left unchanged. Returns the updated `additionalContactID`.

### Business Rules

- The contact's owning customer is looked up automatically and validated against the authenticated office(s); the request is rejected if that customer does not belong to your office.
- Phone numbers (`phone`, `phone2`) are automatically stripped of non-numeric characters and leading `1` country code before storage.
- Phone extensions (`phoneExt`, `phone2Ext`) are stripped of all non-numeric characters.
- `email`, if supplied, must be a valid email address or the request is rejected.
- `dateUpdated` and `editedBy` are set automatically to the current timestamp and the authenticated employee, respectively.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `additionalContactID` | int | Yes | Primary key of the additional contact to update. |
| `fname` | string | No | First name of the contact. |
| `lname` | string | No | Last name of the contact. |
| `companyName` | string | No | Company or business name. |
| `address` | string | No | Street address. |
| `city` | string | No | City. |
| `state` | string | No | Two-letter state code (e.g. `TX`). |
| `zip` | string | No | Zip / postal code. |
| `phone` | string | No | Primary phone number. Non-numeric characters and leading `1` are stripped automatically. |
| `phoneExt` | string | No | Extension for the primary phone number. Non-numeric characters are stripped. |
| `phone2` | string | No | Secondary phone number. Non-numeric characters and leading `1` are stripped automatically. |
| `phone2Ext` | string | No | Extension for the secondary phone number. Non-numeric characters are stripped. |
| `email` | string | No | Email address for the contact. Must be a valid email format. |
| `smsReminders` | int | No | Set to `1` to opt the contact in for SMS reminders. |
| `phoneReminders` | int | No | Set to `1` to opt the contact in for phone call reminders. |
| `emailReminders` | int | No | Set to `1` to opt the contact in for email reminders. |
| `contactType` | enum | No | Role of the contact. Valid values: `SERVICE`, `BILLING`, `SERVICE_BILLING`, `BUSINESS`, `TERMITE`. |
| `additionalContactTypeID` | int | No | The type of additional contact, referencing the configured contact types (Admin > Preferences > Customer Preferences > Additional Contact Types). |
| `businessContactID` | int | No | Reference to a business contact record, if applicable. |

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
  "endpoint": "additionalContact",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the additionalContactID of the affected record
  "propertyName": "result"
}}
```
