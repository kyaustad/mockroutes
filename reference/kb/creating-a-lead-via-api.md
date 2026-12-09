---
title: "Creating a Lead via API"
slug: "creating-a-lead-via-api"
updated: 2026-10-29T16:51:23Z
published: 2026-10-29T16:51:23Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/creating-a-lead-via-api"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Creating a Lead via API

FR
    FieldRoutes

# Creating a Lead via API

Step-by-step guide to creating and managing leads using the FieldRoutes REST API.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header)**Format:** application/json

## 1. Overview

Leads in FieldRoutes represent prospective customers who have not yet been converted into active service subscribers. Creating a lead via the API is a multi-step process that involves creating a customer record, creating a subscription, and converting that subscription into a lead.

Common use-cases include:

- Syncing leads from an external CRM or marketing platform into FieldRoutes
- Automating lead capture from web forms or landing pages
- Bulk-importing prospective customer lists with lead pipeline stages

**Tip**
    The `convertToLead` flag on `subscription/create` handles the lead conversion automatically in a single call, so you only need two API requests for the basic flow: one to create the customer and one to create the subscription as a lead.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/customer/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/customer/create HTTP/1.1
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
  

## 3. Lead Creation Workflow

Creating a lead requires a minimum of two API calls. An optional third call lets you assign a pipeline stage.

        Step 1<small style="display:block; font-weight:400; font-size:11px; opacity:0.85">customer/create</small>
      →
      
        Step 2<small style="display:block; font-weight:400; font-size:11px; opacity:0.85">subscription/create</small>
      →
      
        Step 3 (optional)<small style="display:block; font-weight:400; font-size:11px; color:#6c757d">subscription/updateLeadStage</small>

| Step | Endpoint | Purpose |
| --- | --- | --- |
| **1** | `customer/create` | Create the customer record. The customer defaults to status `0` (Inactive/Frozen). |
| **2** | `subscription/create` | Create a subscription for the customer and use `convertToLead: 1` to immediately convert it to a lead. |
| **3** | `subscription/updateLeadStage` | (Optional) Assign a lead pipeline stage, update lead status, or set a lost reason. |

## 4. Step 1 — Create the Customer

POST
    /api/customer/create

Create a new customer record. For leads, the customer is typically created with minimal information. The customer will default to status `0` (Inactive/Frozen) when no active subscriptions are present.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `fname` | string | No | Customer first name. |
| `lname` | string | No | Customer last name. |
| `companyName` | string | No | Company or business name. |
| `address` | string | No | Service address street. |
| `city` | string | No | Service address city. |
| `state` | string | No | Two-letter state code (e.g. `FL`). |
| `zip` | string | No | Service address ZIP/postal code. |
| `phone1` | string | No | Primary phone number. |
| `phone2` | string | No | Secondary phone number. |
| `email` | string | No | Customer email address. |
| `officeID` | int | Conditional | Office that owns this customer. **Required when using a global API key**; otherwise defaults to the office associated with your credentials. |
| `sourceID` | int | No | Customer source/referral ID. |
| `employeeID` | int | No | Sales rep or employee ID. |

### Minimal Request

```
// Minimal data needed — customer defaults to status 0 (Frozen/Inactive)
POST /api/customer/create

{
  "fname": "Daniel",
  "lname": "Smith"
}
```

### Complete Request

```
// More complete customer object with address and contact info
POST /api/customer/create

{
  "fname": "Susan",
  "lname": "Turner",
  "address": "124 Service address St",
  "city": "Naples",
  "state": "FL",
  "zip": "34112",
  "phone1": "5814414568",
  "officeID": 2           // required when using a global API key
}
```

### Response

```
{
  "success": true,
  "result":  123456       // newly created customerID
}
```

**Important**
    Save the `result` value from the response — this is the **customerID** you will need in Step 2 when creating the subscription.
  

## 5. Step 2 — Create the Subscription & Convert to Lead

POST
    /api/subscription/create

Create a subscription for the customer and convert it to a lead in a single request by setting `convertToLead: 1`. This automatically changes the subscription status to lead (`active = -3`) and creates the associated lead record.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `customerID` | int | Yes | The customer ID returned from `customer/create`. |
| `serviceID` | int | Yes | The service type ID for this subscription. |
| `convertToLead` | int | No | Set to `1` to automatically convert the subscription to a lead after creation. |
| `active` | int | No | Subscription status. `0` = Frozen, `1` = Active (default), `-3` = Lead. |
| `frequency` | int | No | Service schedule frequency. `0` = one-time, `-1` = as needed, `&gt;0` = interval in days. |
| `billingFrequency` | int | No | How often an invoice is generated. Defaults to `-1`. |
| `serviceCharge` | int | No | Amount per recurring service in cents. |
| `initialCharge` | int | No | Initial service charge in cents. |
| `leadValue` | int | No | Estimated monetary value of the lead. |
| `sourceID` | int | No | Lead source ID for tracking. |
| `soldBy` | int | No | Employee ID of the salesperson. |

### Basic Lead Request

```
// Minimum fields needed to create a lead subscription
POST /api/subscription/create

{
  "customerID": 123456,
  "serviceID": 123,
  "convertToLead": 1        // directly convert to lead
}
```

### Response

```
{
  "success": true,
  "result":  78901        // newly created subscriptionID
}
```

**What happens behind the scenes**
    When `convertToLead: 1` is set, the API creates the subscription and then immediately calls the lead conversion logic. The subscription status is set to `-3` (Lead) and a lead record is created with status `0` (Open).
  

## 6. Step 3 — Update the Lead Stage

POST
    /api/subscription/updateLeadStage

Use this endpoint to manage a lead after creation: assign a pipeline stage, update the lead status (e.g. mark as won or lost), or retroactively convert an existing subscription to a lead.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `subscriptionID` | int | Yes | The subscription ID to update. Alternatively, use `subscriptionLink` if you track an external reference. |
| `status` | int | No | Lead status: `0` = Convert to Lead (Open), `1` = Won (convert to active subscription), `2` = Lost, `3` = Void. |
| `stageID` | int | No | Pipeline stage ID. Stages are defined per office. Set to `0` to clear the current stage. |
| `lostReason` | int | No | Lost reason ID. Use when marking a lead as lost (`status: 2`). |
| `subscriptionLink` | string | No | Alternative to `subscriptionID`. An external reference string that maps to the subscription. |

### Lead Status Reference

| Status Value | Name | Effect |
| --- | --- | --- |
| `0` | Open / Convert to Lead | Converts a regular subscription into a lead. Subscription status becomes `-3`. |
| `1` | Won | Converts the lead back into an active subscription. Customer becomes active. |
| `2` | Lost | Marks the lead as lost. Optionally pair with `lostReason`. |
| `3` | Void | Voids the lead record. |

### Convert an Existing Subscription to a Lead

```
// Set status=0 to convert an existing subscription to a lead
POST /api/subscription/updateLeadStage

{
  "subscriptionID": 12345,
  "status": 0               // convert subscription to lead
}
```

### Assign a Pipeline Stage

```
// Update the lead's pipeline stage (stages are defined per office)
POST /api/subscription/updateLeadStage

{
  "subscriptionID": 12345,
  "stageID": 1              // e.g. "Provided Quote" — stages vary by office
}
```

### Mark a Lead as Won

```
// Setting status=1 converts the lead into an active subscription/customer
POST /api/subscription/updateLeadStage

{
  "subscriptionID": 12345,
  "status": 1               // lead won — converted to active customer
}
```

### Response

```
{
  "success": true,
  "result":  true
}
```

## 7. Error Handling

All error responses share a consistent envelope:

```
{
  "success":   false,
  "errorCode": 1001,
  "error":     "Human-readable description of the error."
}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | Missing or invalid `authenticationToken` / `authenticationKey`. |
| `403` | Your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value (e.g. invalid `customerID` or `serviceID`). |
| `404` | Referenced record not found (e.g. subscription does not exist for the given ID). |
| `500` | Internal server error — contact FieldRoutes support. |

**Common Pitfalls**

- Using a **global API key** without specifying `officeID` on `customer/create`.
- Passing an invalid `serviceID` that does not belong to the target office.
- Attempting to convert a subscription that is already in lead status (`active = -3`) again.
- Referencing a `stageID` that does not exist for the office.

## 8. Full Examples

  
  

### Example A — Create a Minimal Lead (Two Requests)

The simplest way to create a lead: provide just a name, then create the subscription with lead conversion.

1 Create the Customer

```
## Request
POST /api/customer/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "fname": "Daniel",
  "lname": "Smith"
}

## Response
{
  "success": true,
  "result":  123456
}
```

2 Create the Subscription as a Lead

```
## Request — use the customerID from Step 1
POST /api/subscription/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "customerID": 123456,
  "serviceID": 123,
  "convertToLead": 1
}

## Response
{
  "success": true,
  "result":  78901
}
```

**Result**
    A lead is now visible in the FieldRoutes Leads pipeline with customer "Daniel Smith" and an open status.
  

  
  

### Example B — Create a Complete Lead with Full Contact Info

A more realistic lead creation that includes address, phone, and office assignment.

1 Create the Customer

```
## Request
POST /api/customer/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "fname": "Susan",
  "lname": "Turner",
  "address": "124 Service address St",
  "city": "Naples",
  "state": "FL",
  "zip": "34112",
  "phone1": "5814414568",
  "officeID": 2              // required when using a global API key
}

## Response
{
  "success": true,
  "result":  123457
}
```

2 Create the Subscription as a Lead

```
## Request
POST /api/subscription/create HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "customerID": 123457,
  "serviceID": 123,
  "convertToLead": 1
}

## Response
{
  "success": true,
  "result":  78902
}
```

  
  

### Example C — Convert an Existing Subscription to a Lead

If a subscription was already created but not marked as a lead, you can retroactively convert it and assign a pipeline stage.

1 Convert the Subscription to a Lead

```
## Request — set status=0 to convert to lead
POST /api/subscription/updateLeadStage HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "subscriptionID": 12345,
  "status": 0
}

## Response
{
  "success": true,
  "result":  true
}
```

2 Assign a Pipeline Stage

```
## Request — stages are configured per office
POST /api/subscription/updateLeadStage HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "subscriptionID": 12345,
  "stageID": 1               // e.g. "Provided Quote"
}

## Response
{
  "success": true,
  "result":  true
}
```

  
  

### Example D — Mark a Lead as Won

When a lead converts to a paying customer, set `status: 1` to mark it as won. This activates the subscription and customer.

```
## Request
POST /api/subscription/updateLeadStage HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "subscriptionID": 12345,
  "status": 1               // lead won — converts to active subscription
}

## Response
{
  "success": true,
  "result":  true
}
```

**What happens when a lead is won?**
    The subscription status changes from `-3` (Lead) to `1` (Active), the customer status becomes active, and the subscription enters the normal service job pool for scheduling.
