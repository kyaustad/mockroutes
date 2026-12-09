---
title: "Get"
slug: "additional-contacts-get"
updated: 2026-10-16T22:29:56Z
published: 2026-10-16T22:29:56Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/additional-contacts-get"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Get

## 5. Get

POST
    /api/additionalContact/get

Retrieves a single additional contact record by its primary key. The contact must belong to a customer within the authenticated office(s).

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `additionalContactID` | int | Yes | The primary key of the additional contact to retrieve. |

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
  "endpoint": "additionalContact",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "additionalContacts": [
    {
      "additionalContactID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyName": "additionalContacts"
}}
```
