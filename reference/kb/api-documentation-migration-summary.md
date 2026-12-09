---
title: "API Documentation Migration Summary"
slug: "api-documentation-migration-summary"
updated: 2026-10-16T22:30:16Z
published: 2026-10-16T22:30:16Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/api-documentation-migration-summary"
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# API Documentation Migration Summary

FR
    FieldRoutes

# API Documentation Migration Summary

What changed in the FieldRoutes API between the legacy api.fieldroutes.com documentation and this site.

**Endpoints compared:** 243 → 299**Source:** Legacy docs vs. current API spec

## About This Summary

FieldRoutes API documentation moved from `api.fieldroutes.com` to this site. Your bookmarks and links to `api.fieldroutes.com` keep working and redirect here.

This page lists everything that changed between the last version of the legacy documentation and the current API. Changes after the move are listed in each release hub on the [API Release Notes](/apidocs/api-release-notes) page.

## Summary of Changes

Comparing the current API spec to the legacy documentation, the API grew from **243** documented endpoints to **299** — entirely through additions. No endpoint, parameter, or response field that existed in the legacy docs was removed.

9New resources56New endpoints total30Existing resources with new fields168New request parameters127New response fields0Endpoints or fields removed

## Added: New Resources

These 9 resources don't appear in the legacy documentation at all. They add up to 48 new endpoints (Bundle Subscription — 6, Collection Stage — 4, Condition — 12, Contact Type — 5, Data Link — 6, License — 6, On My Way Notification — 3, Payment Priority — 3, Welcome Checklist — 3).

| Resource | # Endpoints | Actions |
| --- | --- | --- |
| [Bundle Subscription](/apidocs/bundle-subscriptions-search-list) | 6 | [id], create, delete, get, search, update |
| [Collection Stage](/apidocs/collection-stages-search-list) | 4 | [id], get, search, update |
| [Condition](/apidocs/conditions-search-list) | 12 | [id], create, createEncodedImage, createImage, createRecommendedService, delete, deleteRecommendedService, get, getRecommendedServices, search, unresolve, update |
| [Contact Type](/apidocs/contact-types-search-list) | 5 | [id], create, get, search, update |
| [Data Link](/apidocs/data-links-search-list) | 6 | [id], create, delete, get, search, update |
| [License](/apidocs/licenses-search-list) | 6 | [id], create, delete, get, search, update |
| [On My Way Notification](/apidocs/on-my-way-notifications-search-list) | 3 | [id], get, search |
| [Payment Priority](/apidocs/payment-prioritys-search-list) | 3 | [id], get, search |
| [Welcome Checklist](/apidocs/welcome-checklists-search-list) | 3 | [id], get, search |

## Added: New Actions on Existing Resources

These resources already existed in the legacy docs but gained 8 new endpoints.

| Resource | New Endpoint |
| --- | --- |
| [Additional Contact](/apidocs/additional-contacts-search-list) | `/additionalContact/update` |
| [Appointment](/apidocs/appointments-search-list) | `/appointment/reschedule` |
| [Generic Flag](/apidocs/generic-flags-search-list) | `/genericFlag/create` |
| [Generic Flag](/apidocs/generic-flags-search-list) | `/genericFlag/update` |
| [Payment](/apidocs/payments-search-list) | `/payment/createWriteoff` |
| [Route](/apidocs/routes-search-list) | `/route/updateDistanceScore` |
| [Service Plan Round](/apidocs/service-plan-rounds-search-list) | `/servicePlanRound/optOut` |
| [Spot](/apidocs/spots-search-list) | `/spot/getSimple` |

## Added: New Fields & Parameters

On top of the new endpoints above, 30 existing resources now accept new request parameters and/or return new response fields that weren't documented on the legacy site. If your integration already parses responses from these endpoints, no action is required — these are additive and your existing field handling is unaffected.

| Resource | New Request Parameters | New Response Fields |
| --- | --- | --- |
| [Access Control](/apidocs/access-controls-search-list) | — | `actionOnCollections` `actionOnConsolidateInvoices` `actionOnDisbursements` `actionOnPaymentBatches` `actionOnPaymentHistory` `actionOnPrepaymentBatches` `actionOnStoredCards` `editConveniencePayments` `editCreditMemos` `editExternalAppointmentNotes` `manualEquipmentScan` `mobileIgnoreMinContractLength` `overrideCustomerRequirements` `runAccountsReceivable` `runAccountsWithCredits` `runAutoPayBalances` `viewAccountsReceivable` `viewAccountsWithCredits` `viewArOversightReport` `viewAutoPayBalances` `viewBillingByServiceType` `viewCollections` `viewConsolidateInvoices` `viewForecastReport` `viewPaymentBatches` `viewPaymentHistory` `viewPaymentsByServiceType` `viewPrepaymentBatches` `viewSalesCollections` `viewSalesFeed` `viewStoredCards` `viewTechCollections` `viewTimer` |
| [Additional Contact](/apidocs/additional-contacts-search-list) | `additionalContactTypeID` `customerID` `dateCreated` `dateUpdated` | — |
| [Appointment](/apidocs/appointments-search-list) | `appointmentID` `customerID` `employeeIDs` `groupID` `includeCommissionSplit` `includeGenericFlagAssignments` `lock` `lockedBy` `originalAppointmentID` `temperature` `type` `welcomeChecklistCompletionMax` `welcomeChecklistCompletionMin` `windDirection` `windSpeed` | `cancellationReasonID` `dueDate` `groupID` `isCustomProduction` `productionValue` `tempSpotID` `welcomeCallStatus` `welcomeChecklistCompletion` |
| [Appointment Reminder](/apidocs/appointment-reminders-search-list) | `appointmentID` `dateSent` `emailSent` `reminderID` `status` `text` | — |
| [Changelog](/apidocs/changelogs-search-list) | `dateChangedEnd` `dateChangedStart` `employeeIDs` | — |
| [Contract](/apidocs/contracts-search-list) | `base64EncodedFile` `contractID` `dateSigned` `emailCustomer` `employeeID` `notifyCustomerOnSignedAgreement` `subscriptionID` `subscriptionLink` | — |
| [Customer](/apidocs/customers-search-list) | `customerID` `customerNumber` `lotSize` `subSourceID` | `customerNumber` `customerSubSource` `customerSubSourceID` `districtCode1` `districtCode2` `districtCode3` `districtCode4` `districtCode5` `isSMSOptedOut` `lotSize` `notes` `subPropertyType` |
| [Customer Flag](/apidocs/customer-flag-search-list) | `customerID` | — |
| [Diagram](/apidocs/diagrams-search-list) | `diagramID` | — |
| [Document](/apidocs/documents-search-list) | `customerID` `description` `encodedFile` `filename` `uploadID` | — |
| [Door](/apidocs/doors-search-list) | `dateUpdated` `officeIDs` | `dateUpdated` `officeID` |
| [Employee](/apidocs/employees-search-list) | `dateUpdatedStart` `employeeID` `fname` `ignoreOfficeRadius` `lname` `nickname` `twoFactorConfigDueDate` `twoFactorRequired` `username` | `commissionRate` `salesCommissionRate` `scheduleCommissionRate` `serviceCommissionRate` `twoFactorConfigDueDate` `twoFactorRequired` |
| [Form](/apidocs/forms-search-list) | `contractIDs` | `contractID` |
| [Generic Flag Assignment](/apidocs/generic-flag-assignments-search-list) | `entityID` `genericFlagAssignmentID` `genericFlagID` `type` | — |
| [Group](/apidocs/groups-search-list) | `groupID` | — |
| [Note](/apidocs/notes-search-list) | `contactID` `contactType` `customerID` `date` `notes` `showOnInvoice` | `clicksCount` `emailStatus` `openCount` |
| [Office](/apidocs/offices-search-list) | — | `officeLatitude` `officeLongitude` |
| [Payment](/apidocs/payments-search-list) | `amount` `cardType` `customerID` `doCharge` `lastFour` `notes` `paymentID` `paymentMethod` `subscriptionID` `subscriptionIDs` | `cardType` `customerNotes` `subscriptionID` |
| [Payment Profile](/apidocs/payment-profiles-search-list) | `accountNumber` `billingEmail` `customerID` `includeConveniencePayment` `lastFour` `paymentMethod` `paymentProfileID` `routingNumber` | `conveniencePaymentPlans` |
| [Product](/apidocs/products-search-list) | `amount` `category` `code` `description` `productID` `recurring` `salesVisible` `taxable` `visible` | — |
| [Review](/apidocs/reviews-search-list) | `appointmentID` `customerID` `feedback` `feedbackID` `starRating` `time` | — |
| [Route](/apidocs/routes-search-list) | `lockedRoute` `routeID` `title` | `capacityEstimateValue` `estimatedAppointmentsDurationMinutes` `estimatedDrivingDurationSeconds` `lockedRoute` `totalDistance` |
| [Service Plan](/apidocs/service-plans-search-list) | `addInitialService` `autoSchedule` `autopayPaymentProfileID` `billingCustomSchedule` `billingCustomScheduleTemplateID` `capacityEstimateValue` `customSchedule` `customerID` `dateAdded` `initialBillingDate` `initialCharge` `initialServiceDate` `onHold` `serviceID` `soldDate` `subSourceID` `subscriptionID` | `autopayPaymentProfileID` `billingTermsDays` `cancelledBy` `capacityEstimate` `customScheduleID` `nextAppointmentDueDate` `onHold` `subSource` `subSourceID` |
| [Service Plan Round](/apidocs/service-plan-rounds-search-list) | `onHold` `subSourceID` `subscriptionID` | `autopayPaymentProfileID` `billingTermsDays` `cancelledBy` `capacityEstimate` `customScheduleID` `nextAppointmentDueDate` `onHold` `subSource` `subSourceID` |
| [Service Type](/apidocs/service-types-search-list) | `includeQuickBooksAccount` `templateType` | `billingFrequency` `billingTermsDays` `defaultFollowupDelay` `salesVisible` `templateType` |
| [Skill](/apidocs/skills-search-list) | `name` `officeID` `skillID` `visible` | — |
| [Spot](/apidocs/spots-search-list) | `duration` `skipBuild` | — |
| [Subscription](/apidocs/subscriptions-search-list) | `addInitialService` `addOnID` `amount` `autoSchedule` `autopayPaymentProfileID` `billingCustomSchedule` `billingCustomScheduleTemplateID` `capacityEstimateValue` `customSchedule` `customerID` `dateAdded` `includeCustomSchedule` `initialBillingDate` `initialCharge` `initialServiceDate` `onHold` `productID` `serviceID` `soldDate` `subSourceID` `subscriptionID` | `addOnID` `amount` `autopayPaymentProfileID` `billingTermsDays` `cancelledBy` `capacityEstimate` `creditTo` `customScheduleID` `description` `nextAppointmentDueDate` `onHold` `productID` `quantity` `subSource` `subSourceID` `subscriptionID` `taxable` |
| [Task](/apidocs/tasks-search-list) | `customerID` `taskID` `type` | — |
| [Ticket](/apidocs/tickets-search-list) | `amount` `customerID` `date` `isCustomProduction` `itemID` `serviceCharge` `serviceID` `subscriptionID` `taxable` `ticketID` | `amount` `creditTo` `description` `isCustomProduction` `itemID` `productID` `quantity` `serviceID` `taxable` `ticketID` `unitID` |

## Known Issues Carried Over

One documentation artifact was present in *both* the legacy docs and the current spec, so it isn't a migration change — but it's worth flagging since it will otherwise look like a broken diff.

**`/compassCustomer/search` — malformed `officeIDs` parameter**
    The office filter parameter is defined incorrectly in both the legacy docs and the current spec: instead of a
    single `officeIDs` parameter, it's split into three broken entries (an unnamed parameter and two
    parameters literally named `1` and `2`, with single-character types `o`,
    `c`, `d`). This looks like a copy/paste or codegen artifact from when the parameter was
    defined. It has no functional impact on the endpoint (`officeIDs` still works as documented on other
    `search` endpoints), but the source spec should be corrected so it renders properly on the new site.
  

## What Didn't Change

**No breaking changes detected**
    Every endpoint, request parameter, and response field documented on the legacy site is still present in the
    current API spec. This migration is purely additive as far as the spec comparison can tell — existing
    integrations do not need to change anything.
  

A handful of response fields also had their documented type corrected for accuracy (`route` and `customer` ID-list fields were documented as `integer` but are actually returned as `string`). These are documentation-accuracy fixes, not behavior changes — the API's actual response format hasn't changed.
