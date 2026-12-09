---
title: "Search / List"
slug: "tickets-search-list"
updated: 2026-10-16T22:30:14Z
published: 2026-10-16T22:30:14Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/tickets-search-list"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Search / List

## 4. Search / List

POST
    /api/ticket/search

Returns a list of ticket IDs (and optionally full records with nested line items) matching the supplied filters. All filters are combined with AND logic. By default, only active (`status=1`) and inactive (`status=0`) tickets are returned; ticket templates (`status=-1`) are excluded unless you explicitly filter for them.

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `officeIDs` | int\|int[] | No | Filter to tickets belonging to one or more offices. Accepts a single ID or an array of IDs. |
| `ticketIDs` | int\|int[] | No | Return specific tickets by their primary key. Accepts a single ID or an array of IDs. |
| `status` | int\|int[] | No | Filter by ticket status. `1` = active (counts toward balance), `0` = inactive, `-1` = ticket template. Defaults to `[0, 1]` if not specified. Pass `-1` to retrieve subscription ticket templates. **Note:** the search parameter is named `status`, but the same field is returned as `active` in ticket records. |
| `customerIDs` | int\|int[] | No | Filter to tickets belonging to one or more customers. |
| `recurringTemplateSubscriptionIDs` | int\|int[] | No | Filter to recurring ticket templates for specific subscriptions. When a ticket has a recurring template subscription ID, it represents a recurring ticket template that defines the pricing for future billing cycles. |
| `dateCreated` | date | No | Filter by ticket creation date. Supports range operators (e.g., `YYYY-MM-DD` for exact match, or paired with start/end for ranges). |
| `invoiceDate` | date | No | Filter by the invoice/billing date assigned to the ticket. |
| `dateUpdated` | date | No | Filter by the date the ticket was last modified. Useful for incremental syncs with external systems. |
| `balance` | decimal | No | Filter by remaining unpaid balance. For example, use a range filter to find tickets with a balance greater than `0` to locate unpaid invoices. |
| `subTotal` | decimal | No | Filter by the pre-tax subtotal amount. |
| `total` | decimal | No | Filter by the grand total (subtotal + tax). |
| `taxAmount` | decimal | No | Filter by the tax amount on the ticket. |
| `isCustomProduction` | int | No | Filter by whether `productionValue` was set manually (`1`) or is system-derived from `subTotal` (`0`). |
| `appointmentIDs` | int\|int[] | No | Filter to tickets generated for specific appointments. Note that not all tickets are attached to appointments — recurring billing and administrative invoices will not match this filter. |
| `subscriptionIDs` | int\|int[] | No | Filter to ticket templates associated with specific subscriptions. This is primarily used for retrieving template tickets that define the pricing structure for a subscription. |
| `templateType` | string | No | Filter by template type. `I` = initial ticket template, `R` = recurring ticket template, `NA` = not a template (regular invoices). |
| `includeData` | bool | No | If `1`, return full ticket records (including nested `items`) in addition to IDs. **Limited to 1,000 rows per request.** |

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
  "requestAction": "search",
  "endpoint": "ticket",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "ticketIDs": [101, 102],
  "propertyName": "ticketIDs"
}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "ticketIDsNoDataExported": [],
  "tickets": [
    {
      "ticketID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "tickets"
}
```
