---
title: "Create"
slug: "tickets-create"
updated: 2026-10-16T22:30:16Z
published: 2026-10-16T22:30:16Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/tickets-create"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Create

## 6. Create

POST
    /api/ticket/create

Creates a new ticket (invoice) for a customer. Returns the newly created `ticketID`. The ticket is immediately active and added to the customer’s balance unless a different `status` is specified.

**Add-Ons at Creation**
    You can include an `addons` array in the create request to attach line items in a single call. Each add-on object follows the same structure as [createAddOn](/apidocs/tickets-create#createaddon) parameters (minus the `ticketID`, which is assigned automatically).
  **Monthly Close Restriction**
    The invoice `date` must be after the office’s monthly close date. Attempting to create a ticket with a date on or before the closed period will be rejected.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `customerID` | int | Yes | The customer who owns this ticket. Must be a valid customer in the current office. |
| `serviceID` | int | Yes | The service type for this ticket. Foreign key to `serviceTypes`. Must belong to the current office. Pass `0` for a generic/unclassified invoice. |
| `date` | date | Yes | Invoice date in `YYYY-MM-DD` format. Must be after the office’s monthly close date. |
| `serviceCharge` | number | Yes | Base service charge amount in USD. Must be a positive number. Rounded to 2 decimal places. |
| `subscriptionID` | int | Yes | Subscription this ticket template is associated with. Pass `0` for standalone invoices not tied to a subscription. |
| `billToAccountID` | int | No | Alternate billing account. Defaults to the customer’s configured billing account. Must be a valid customer in the current office if specified. |
| `serviceTaxable` | int | No | `1` = taxable, `0` = not taxable. Defaults to the taxability setting of the specified `serviceID`. |
| `additionalNotes` | string | No | Free-text notes to display on the invoice. Useful for special instructions or internal documentation. |
| `status` | int | No | Ticket status. `1` = active (default), `0` = inactive, `-1` = ticket template. Allowed values: `-1`, `0`, `1`. |
| `templateType` | string | No | Template classification. `R` = recurring template, `I` = initial template, `NA` = not a template (default). Allowed values: `R`, `I`, `NA`. |
| `productionValue` | number | No | Override the production value for reporting and commission purposes. A value greater than `0` is saved as a custom production value (`isCustomProduction = 1`). `0`, `-1`, or omitting it uses the system-calculated value (`isCustomProduction = 0`). Must be numeric. |
| `addons` | array | No | Array of line-item add-on objects to attach to the ticket. Each object uses the [createAddOn](/apidocs/tickets-create#createaddon) parameter structure. Send an empty array or `false` to create a ticket with no add-ons. |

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
  "endpoint": "ticket",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the ticketID of the affected record
  "propertyName": "result"
}}
```
