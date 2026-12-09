---
title: "Changelogs"
slug: "changelogs"
updated: 2026-10-16T22:28:48Z
published: 2026-10-16T22:28:48Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/changelogs"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Changelogs

FR
    FieldRoutes

# Changelogs API Reference

Retrieve audit-trail records that track changes made to entities across the system.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Changelogs API provides **read-only** access to the audit trail maintained by FieldRoutes. Every time a user or system process modifies a record (customer, subscription, appointment, etc.), a changelog entry is created with the details of who made the change, when, and what was modified.

Common use-cases include:

- Building compliance and audit reports by retrieving all changes within a date range.
- Tracking which employee modified a specific customer or subscription record.
- Synchronizing change history to an external data warehouse or BI tool.

**Tip**
    Use the `dateChangedStart` and `dateChangedEnd` filters to efficiently pull incremental changes since your last sync rather than fetching the entire history.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/changelog/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/changelog/search HTTP/1.1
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
  

## 3. Data Model

The following fields are returned in full Changelog records.

| Field | Type | Description |
| --- | --- | --- |
| `changeID` | int | Unique primary key of the changelog entry. |
| `classID` | int | Number identifying the type of record that changed. See the [classID reference](/apidocs/changelogs#class-ids) below. |
| `class` | string | Name of the record type for the `classID` (e.g., `Customer`, `Subscription`, `InsectsAction`). See the [classID reference](/apidocs/changelogs#class-ids) below. |
| `dateChanged` | datetime | Timestamp when this change was made. |
| `employeeID` | int | ID of the employee who made the change. |
| `notes` | json | JSON-encoded object representing the details of the change that was made (before/after values). |
| `referenceID` | int | ID of the specific record (of the given class) that was changed. |

### classID Reference

Use these values with the `classID` search filter. The `class` column shows the exact value the API returns in the `class` field, and **Record Type** is the name shown in the Change Log report in FieldRoutes. `referenceID` is the ID of the changed record of that type — for example, with `classID` `8` (Customer) it is the `customerID`.

| classID | class | Record Type |
| --- | --- | --- |
| `1` | `Employee` | Employee |
| `2` | `Group` | Group |
| `3` | `Route` | Route |
| `4` | `Appointment` | Appointment |
| `5` | `Ticket` | Ticket |
| `6` | `PaymentProfile` | Payment Profile |
| `7` | `Subscription` | Subscription |
| `8` | `Customer` | Customer |
| `9` | `Diagram` | Diagram |
| `10` | `InsectsAction` | Target Issues (Insects) |
| `11` | `ServiceTypesAction` | Service Types |
| `12` | `SprayRigsAction` | Spray Rigs |
| `13` | `PreSetNotesAction` | Preset Notes |
| `14` | `EquipmentTypesAction` | Equipment Types |
| `15` | `AddOnsAction` | Add-ons |
| `16` | `FrequencyAction` | Frequency Options |
| `17` | `GenericFlagsAction` | Generic Flags |
| `18` | `CancellationReasonsAction` | Cancellation Reasons |
| `19` | `CustomerSourcesAction` | Customer Sources |
| `20` | `DivisionsAction` | Divisions |
| `21` | `Unit` | Unit |
| `22` | `VoiceMessagesAction` | Voice Messages |
| `23` | `AccessControlProfilesAction` | Access Control Profiles |
| `24` | `RegionsAction` | Route Regions |
| `25` | `LeadStagesAction` | Lead Stages |
| `26` | `SalesAidesAction` | Sales Aides |
| `27` | `ContractTemplatesAction` | Contract Templates |
| `28` | `FormTemplatesAction` | Form Templates |
| `29` | `BillingLetterTemplatesAction` | Billing Letter Templates |
| `30` | `DealsAction` | Deals |
| `31` | `PreferencesAction` | Preferences |
| `32` | `OfficeInfoAction` | Office Info |
| `33` | `MerchantInfoAction` | Merchant Info |
| `34` | `CustomerCommunicationsAction` | Customer Communications |
| `35` | `ChemicalsAction` | Products (Chemicals) |
| `36` | `NoteTypesAction` | Note Types |
| `37` | `DiagramMarkersAction` | Diagram Markers |
| `38` | `SocialNetworkAction` | Social Network |
| `39` | `LocationAction` | Target Areas (Locations) |
| `40` | `LostReasonsAction` | Lead Lost Reasons |
| `41` | `NoteCategoriesAction` | Note Categories |
| `42` | `Document` | Document |
| `43` | `ClockCategoriesAction` | Clock Categories |
| `44` | `ObjectionsAction` | Objections |
| `45` | `CompetitorsAction` | Competitors |
| `46` | `CommissionRateAction` | Commission Rates |
| `47` | `CreditCardImportAction` | Credit Card Imports |
| `48` | `"48"` (number only) | Custom Schedules |
| `49` | `"49"` (number only) | Custom Schedule Templates |
| `50` | `PreferencesBodyAction` | Preferences Body |
| `51` | `AdditionalContact` | Additional Contacts |
| `52` | `EmailTemplateAction` | Email Templates |
| `53` | `EmailCategoryAction` | Email Categories |
| `54` | `TimeClockEntriesAction` | Time Clock Entries |
| `55` | `ConditionTypesAction` | Condition Types |
| `56` | `ConditionsAction` | Conditions |
| `57` | `ConditionTemplatesAction` | Condition Templates |
| `58` | `StructureTemplatesAction` | Structure Templates |
| `59` | `ExceptionTypesAction` | Exception Types |
| `60` | `StructuresAction` | Structures |
| `61` | `Payment` | Payment |
| `62` | `Task` | Task |
| `63` | `TimeClockSettingsAction` | Time Clock Settings |
| `64` | `VisualRouting` | Visual Routing |
| `65` | `TermiteReportAction` | Termite Reports |
| `66` | `TermiteFindingAction` | WDO Finding (Termite Findings) |
| `67` | `TermiteRecommendationAction` | WDO Recommendation (Termite Recommendations) |
| `68` | `TermiteAreaAction` | Termite Area |
| `69` | `TermiteFindingTemplateAction` | Termite Finding Template |
| `70` | `TermiteRecommendationTemplateAction` | Termite Recommendation Templates |
| `71` | `RenewalNoticeAction` | Renewal Notices |
| `72` | `SubPropertyTypesAction` | Sub-Property Types |
| `73` | `ElementProfile` | Element Profile |
| `74` | `BrainProfile` | Brain Profile |
| `75` | `NMIProfile` | NMI Profile |
| `76` | `SpreedlyProfile` | Spreedly Profile |
| `77` | `RoutesProfile` | Routes Profile |
| `78` | `Equipment` | Equipment |
| `79` | `PayrixProfile` | Payrix Profile |
| `80` | `VendorsAction` | Vendors |
| `81` | `SkillsAction` | Skills |
| `82` | `"82"` (number only) | Deleted Cards |
| `83` | `"83"` (number only) | Deleted ACH Accounts |
| `84` | `SkipReasonsAction` | Skip Reasons |
| `85` | `ServicePlanAction` | Service Plans |
| `86` | `ServicePlanRoundAction` | Service Plan Rounds |
| `87` | `PropertyEstimationCategoriesAction` | Property Estimation Categories |
| `88` | `PropertyEstimationStatsAction` | Property Estimation Stats |
| `89` | `SalesLeaderboardProfileAction` | Sales Leaderboard Profile |
| `92` | `CustomFieldsAction` | Custom Fields |
| `93` | `AffiliateNetworkBillingOffice` | Affiliate Network Billing Office |
| `94` | `PrepayLetterTemplates` | Prepayment Letter Templates |
| `95` | `CommissionRateProfilesAssignedEmployees` | Commission Rate Profiles |
| `96` | `DiscountsAction` | Discounts |
| `97` | `ServiceBundleTemplatesAction` | Service Bundle Templates |
| `98` | `ContractTermsAction` | Contract Terms |
| `99` | `Activity` | Activity |
| `100` | `LicenseAction` | License |
| `101` | `marketingProBillingOfficePreferences` | MarketingPro Billing Office Preferences |
| `102` | `ServiceBundleChildAction` | Service Bundle Children |

**Number-only class values**
    For classIDs `48`, `49`, `82`, and `83`, the `class` field contains the classID number instead of a name. Filtering by `classID` works the same for every value in this table.
  

## 6. Error Handling

All error responses share a consistent envelope:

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
  "endpoint": "changelog",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "changelogIDs": [101, 102],
  "propertyName": "changelogIDs"
}}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "changelogIDsNoDataExported": [],
  "changelogs": [
    {
      "changeID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "changelogs"
}}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value. |
| `404` | Record not found for the supplied identifier. |
| `500` | Internal server error — contact FieldRoutes support. |

## 7. Full Examples

### Example 1: Search changelogs by date range

```
## Request
POST /api/changelog/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "dateChangedStart": "2025-01-01",
  "dateChangedEnd": "2025-01-31",
  "includeData": 1
}

## Response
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
  "endpoint": "changelog",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "changelogIDs": [101, 102],
  "propertyName": "changelogIDs"
}}
```

### Example 2: Search changelogs by employee and class

```
## Request
POST /api/changelog/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "classID": 1,
  "employeeIDs": [42, 55]
}

## Response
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
  "endpoint": "changelog",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "changelogIDs": [101, 102],
  "propertyName": "changelogIDs"
}}
```

### Example 3: Get specific changelog records

```
## Request
POST /api/changelog/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "changeIDs": [5001, 5002]
}

## Response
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
  "endpoint": "changelog",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "changelogs": [
    {
      "changeID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "changelogs"
}}
```
