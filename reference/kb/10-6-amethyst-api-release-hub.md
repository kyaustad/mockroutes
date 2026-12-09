---
title: "10.6 Amethyst API Release Hub"
slug: "10-6-amethyst-api-release-hub"
updated: 2026-10-16T22:31:12Z
published: 2026-10-16T22:31:12Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/10-6-amethyst-api-release-hub"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# 10.6 Amethyst API Release Hub

FR
    FieldRoutes

# 10.6 Amethyst API Release Hub

API updates included in the FieldRoutes 10.6 Amethyst release.

**Release:** 10.6 Amethyst**Production rollout:** October 12, 2026**Full availability:** October 19, 2026

The **10.6 Amethyst** release brings the following updates to the FieldRoutes API. This page lists what changed, when it rolled out, and where to learn more. Amethyst rolls out in stages, so availability can vary slightly by environment. For product changes in Web, Mobile, and Customer Portal, see the [10.6 Amethyst Release Hub](https://knowledgebase.fieldroutes.com/docs/10-6-amethyst-release-hub).

## API Documentation

Enhancement
    

### FieldRoutes API documentation moves to the Knowledge Base

10.6.0 · October 12, 2026

The FieldRoutes API documentation now lives in the FieldRoutes Knowledge Base, with a refreshed layout, a new API Overview, and this Release Notes section to track API changes. Links to `api.fieldroutes.com` redirect to the new site. To see everything that changed from the legacy documentation, read the [API Documentation Migration Summary](/apidocs/api-documentation-migration-summary).

[Learn more →](/apidocs/fieldroutes-api-overview)

## Customers & Customer Sources

New
    

### Customer Source settings and sub-sources in the API

10.6.0 · October 12, 2026

Customer Source records now include `systemReserved` (the source is system-protected and can't be edited) and `subSourceRequired` (a sub-source must be chosen whenever this source is used), plus a nested `subsources` list with each sub-source's ID, name, and visibility. You can also filter `customerSource/search` by `systemReserved` and `subSourceRequired`. Use this to show the right sub-source choices before creating a customer or subscription.

[Learn more →](/apidocs/customer-sources-search-list)

Fixed
    

### Include flags on customer/get now cover every office for global keys

10.6.0 · October 12, 2026

With a global API key, `customer/get` with `includeCancellationReason=1` or `includeAdditionalContacts=1` now returns cancellation notes and additional contacts from every office the key can access, not just its default office.

[Learn more →](/apidocs/customers-get-data)

Fixed
    

### Turning off a manual tax override no longer sets systemTaxOverride

10.6.0 · October 12, 2026

In offices that use ZipTax, setting `overrideTax` from `1` to `0` with `customer/update` recalculates the customer's tax rates from their address without changing `systemTaxOverride`. Previously, the recalculation could set `systemTaxOverride` to `1` on its own.

[Learn more →](/apidocs/customers-update)

## Subscriptions & Scheduling

New
    

### Read and search a subscription's auto-schedule setting

10.6.0 · October 12, 2026

`autoSchedule` could already be set when creating or updating a subscription. It's now returned on subscription records and can be used as a `subscription/search` filter. Values: `-1` = Due Date Method, `0` = No auto-schedule, `1` = Next appointment, `&gt;1` = Next X appointments.

[Learn more →](/apidocs/subscriptions-search-list)

New
    

### See which appointments were auto-scheduled

10.6.0 · October 12, 2026

Appointment records now include `autoScheduled`: `0` means the appointment was placed manually, and a value greater than `0` means it was created by the subscription's auto-schedule.

[Learn more →](/apidocs/appointments-get-data)

New
    

### Include Initial On Custom Schedule

10.6.0 · October 12, 2026

Subscription records now include `includedInitialOnCustomSchedule`, matching the *Include Initial On Custom Schedule* option on the customer card: `1` = the initial service is included, `0` = excluded. It only has an effect on custom-schedule subscriptions (`frequency = -3`).

[Learn more →](/apidocs/subscriptions-get-data)

New
    

### Sentricon anniversary date

10.6.0 · October 12, 2026

Subscription records now include `sentriconAnniversaryDate` for renewal tracking. It's null when the subscription has no Sentricon record.

[Learn more →](/apidocs/subscriptions-get-data)

## Tickets & Billing

Fixed
    

### ticket/createAddOn updates ticket totals right away

10.6.0 · October 12, 2026

`ticket/createAddOn` now recalculates the ticket's subtotal, tax, and total as soon as the line item is added, and updates the customer's autopay balance to match.

[Learn more →](/apidocs/tickets-create-add-on)

Fixed
    

### Recurring template edits update bundle, service plan, and round subscriptions

10.6.0 · October 12, 2026

Editing the recurring invoice template of a bundle, service plan, or round subscription with `ticket/update` now updates that subscription's `recurringCharge` and `contractValue`, as it already did for other subscriptions.

[Learn more →](/apidocs/tickets-update)

## Authentication & Requests

Changed
    

### Authentication failures always return an HTTP error status

10.6.0 · October 12, 2026

A request without an `authenticationKey` or `authenticationToken` now returns HTTP `401`. A request with invalid or expired credentials, or with a key that can't access the endpoint, returns HTTP `403`. These status codes are sent even if you don't pass `httpStatusCodes=1`; previously these failures could return HTTP 200 with `"success": false`. If you already sent `httpStatusCodes=1`, invalid credentials now return `403` instead of `401`.

[Learn more →](/apidocs/fieldroutes-api-overview#essentials)

Changed
    

### 1,000-row limit applies to every request

10.6.0 · October 12, 2026

`search` with `includeData=1` and `get` now return full records for at most 1,000 rows per request, with no exceptions. To retrieve more, page through IDs.

[Learn more →](/apidocs/fieldroutes-api-overview#essentials)

Fixed
    

### ignoredParams no longer lists valid optional parameters

10.6.0 · October 12, 2026

Optional parameters such as `includeCommissionData` on `employee` are no longer incorrectly reported in `ignoredParams`.

[Learn more →](/apidocs/employees-get-data)
