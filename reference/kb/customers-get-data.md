---
title: "Get Data"
slug: "customers-get-data"
updated: 2026-10-16T22:30:01Z
published: 2026-10-16T22:30:01Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/customers-get-data"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get Data

## 5. Get Data

POST
    /api/customer/get

Retrieves full customer records by ID. Returns the complete data model for each requested customer, with optional nested data (subscriptions, flags, cancellation notes, additional contacts, and portal login links).

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `customerIDs` | int\|array | Yes | One or more customer IDs to retrieve. Limited to 1,000 records per request. |
| `includeSubscriptions` | int | No | Send as `1` to include a nested `subscriptions` array for each customer containing all active, inactive, and lead subscription records. |
| `includeCustomerFlag` | int | No | Send as `1` to include a nested `customerFlags` array for each customer. |
| `includeCancellationReason` | int | No | Send as `1` to include a nested `cancellationNotes` array containing notes of type "cancellation reason" associated with each customer. With a global API key, notes from every office the key can access are included. |
| `includeAdditionalContacts` | int | No | Send as `1` to include a nested `additionalContacts` array for each customer (spouses, property managers, etc.). With a global API key, contacts from every office the key can access are included. |
| `includePortalLogin` | int | No | Send as `1` to include `portalLogin` (full URL for customer portal access) and `portalLoginExpires` (datetime in PST). The portal token is guaranteed valid for at least 3 days. |

**Nested Data**
    When `includeSubscriptions=1` is passed, you can also include `includeInitialAppointments` and `includeTicketTemplates` to further enrich each subscription object.
  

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
  "requestAction": "get",
  "endpoint": "customer",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the customerID of the affected record
  "propertyName": "result"
}}
```
