---
title: "Create"
slug: "additional-contacts-create"
updated: 2026-10-16T22:29:56Z
published: 2026-10-16T22:29:56Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/additional-contacts-create"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create

## 6. Create

POST
    /api/additionalContact/create

Creates a new additional contact record associated with a customer. The customer must belong to the office(s) authorized by your API credentials. Returns the newly created `additionalContactID`.

### Business Rules

- The `customerID` is validated against the authenticated office(s). If the customer does not belong to your office, the request is rejected.
- Phone numbers (`phone`, `phone2`) are automatically stripped of non-numeric characters and leading `1` country code before storage.
- Phone extensions (`phoneExt`, `phone2Ext`) are stripped of all non-numeric characters.
- `dateCreated` and `dateUpdated` are set automatically to the current timestamp.
- If `addedBy` is not provided, it defaults to the authenticated employee ID. The `editedBy` field is always set to match `addedBy` on creation.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `customerID` | int | Yes | The customer to associate this contact with. Must belong to the authenticated office. |
| `additionalContactTypeID` | int | Yes | The type of additional contact, referencing the configured contact types (Admin > Preferences > Customer Preferences > Additional Contact Types). |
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
| `email` | string | No | Email address for the contact. |
| `smsReminders` | int | No | Set to `1` to opt the contact in for SMS reminders. |
| `phoneReminders` | int | No | Set to `1` to opt the contact in for phone call reminders. |
| `emailReminders` | int | No | Set to `1` to opt the contact in for email reminders. |
| `contactType` | enum | No | Role of the contact. Valid values: `SERVICE`, `BILLING`, `SERVICE_BILLING`, `BUSINESS`, `TERMITE`. |
| `businessContactID` | int | No | Reference to a business contact record, if applicable. |
| `addedBy` | int | No | Employee ID of the user creating this contact. Defaults to the authenticated employee. |

**Phone Number Formatting**
    You may pass phone numbers in any common format (e.g. `(214) 555-1234`, `+1-214-555-1234`). The system automatically strips non-numeric characters and removes the leading country code before storing.
  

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
  "endpoint": "additionalContact",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the additionalContactID of the affected record
  "propertyName": "result"
}}
```
