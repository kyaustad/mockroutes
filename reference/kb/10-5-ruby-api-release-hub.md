---
title: "10.5 Ruby API Release Hub"
slug: "10-5-ruby-api-release-hub"
updated: 2026-10-16T22:31:12Z
published: 2026-10-16T22:31:12Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/10-5-ruby-api-release-hub"
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# 10.5 Ruby API Release Hub

FR
    FieldRoutes

# 10.5 Ruby API Release Hub

API updates included in the FieldRoutes 10.5 Ruby release.

**Release:** 10.5 Ruby**Production rollout:** Week of July 27, 2026**Latest API update:** 10.5.7 · September 28, 2026

The **10.5 Ruby** release and its patch updates brought the following changes to the FieldRoutes API. Each entry shows the patch it shipped in and when. For product changes in Web, Mobile, and Customer Portal, see the [10.5 Ruby Release Hub](https://knowledgebase.fieldroutes.com/docs/10-5-ruby-release-hub).

## Customers

New
    

### See whether a customer has opted out of SMS

10.5.7 · September 28, 2026

Customer records now include `isSMSOptedOut`: `1` means the customer's primary phone number has opted out of text messages (for example, by replying STOP), and `0` means it hasn't. This is separate from `smsReminders`, which only reflects the customer's reminder preference. Check `isSMSOptedOut` before sending texts from an integration.

[Learn more →](/apidocs/customers-get-data)

Fixed
    

### ZipTax settings now come from the customer's office

10.5.2 · August 19, 2026

`customer/create` and `customer/update` now check whether ZipTax is turned on in the customer's own office, not in the office the API key belongs to. With a multi-office key, tax rates are now calculated (or left alone) according to the right office's settings.

[Learn more →](/apidocs/customers-update)

## Subscriptions & Service Types

New
    

### Schedule the initial appointment when creating a subscription

10.5.7 · September 28, 2026

`subscription/create` accepts `addInitialService` and `initialServiceDate`. When `addInitialService=1`, the initial appointment is booked on `initialServiceDate` using the subscription's scheduling preferences, and the response returns both the `subscriptionID` and the new `initialAppointmentID`. `initialServiceDate` is required when `addInitialService=1`.

[Learn more →](/apidocs/subscriptions-create)

New
    

### Update a subscription's initial charge

10.5.7 · September 28, 2026

`subscription/update` now accepts `initialCharge`. It changes the service charge on the subscription's initial ticket template and keeps the template's existing service type, tax setting, bill-to account, production value, discounts, and items.

[Learn more →](/apidocs/subscriptions-update)

New
    

### Billing terms on service types

10.5.7 · September 28, 2026

Service type records now include `billingTermsDays`, the number of net billing days for subscriptions created from that service type. A value of `-1` means the office's default billing terms are used.

[Learn more →](/apidocs/service-types-get-data)

Changed
    

### Employee fields on subscriptions are matched to the subscription's office

10.5.7 · September 28, 2026

On `subscription/create` and `subscription/update`, the employee IDs in `soldBy`, `soldBy2`, `soldBy3`, `preferredTech`, and `addedBy` are now matched to the employee's record in the subscription's office. If you send the ID of a roaming employee from another office, it's swapped for that employee's account in the subscription's office. If the employee has no record in that office, the request is rejected with an *Invalid employee for field* error.

[Learn more →](/apidocs/subscriptions-update)

## Tickets & Appointments

New
    

### Custom production values on tickets

10.5.0 · August 4, 2026

Tickets now include `isCustomProduction`, which can also be used as a `ticket/search` filter: `1` means `productionValue` was set by hand, and `0` means it's calculated from the ticket's subtotal. When creating or updating a ticket, a `productionValue` greater than `0` is saved as a custom value, while `0`, `-1`, or leaving it out uses the calculated value. On an update, a value that matches the calculated amount isn't marked as custom. A `productionValue` that isn't a number is now rejected. Appointment records also include `isCustomProduction`, which is `1` if any of the appointment's tickets has a custom production value.

[Learn more →](/apidocs/tickets-create)

## Welcome Checklists

New
    

### New Welcome Checklists endpoint

10.5.0 · August 4, 2026

The new read-only `welcomeChecklist` endpoint returns the Welcome Checklist that office staff complete during a customer's welcome call or initial appointment, including each checkbox, notes, household details, and the completion percentage. Records are keyed by `appointmentID` and can be searched by office, appointment, customer, and date updated.

[Learn more →](/apidocs/welcome-checklists-search-list)

## Employees

Fixed
    

### Removed technicians no longer show as selectable on routes

10.5.7 · September 28, 2026

When an employee is saved with `employee/update`, that employee's roaming accounts in other offices are now updated too. They're set inactive when the employee is inactive or no longer has access to that office, so technicians who were removed no longer appear as options on routes.

[Learn more →](/apidocs/employees-update)

## Requests

Fixed
    

### Numbers in JSON bodies are accepted for fixed-value parameters

10.5.7 · September 28, 2026

Parameters that only accept a set list of values no longer reject a valid value sent as a number in a JSON body (for example, `1` instead of `"1"`). Number and text values are now compared the same way.

[Learn more →](/apidocs/fieldroutes-api-overview)

## Moved to 10.6 Amethyst

Changed
    

### Some updates moved to 10.6 Amethyst

Updated October 16, 2026

Customer Source sub-sources, the subscription `autoSchedule`, `includedInitialOnCustomSchedule`, and `sentriconAnniversaryDate` fields, appointment `autoScheduled`, the 401/403 authentication status codes, and the 1,000-row limit were first listed on this page. They shipped with 10.6 Amethyst and are now listed in the [10.6 Amethyst API Release Hub](/apidocs/10-6-amethyst-api-release-hub).

[Learn more →](/apidocs/10-6-amethyst-api-release-hub)
