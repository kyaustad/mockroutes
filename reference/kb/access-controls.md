---
title: "Access Controls"
slug: "access-controls"
updated: 2026-10-16T22:28:36Z
published: 2026-10-16T22:28:36Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/access-controls"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Access Controls

FR
    FieldRoutes

# Access Controls API Reference

Retrieve employee access control profiles and granular permission settings.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Authentication:** Token-based (header or parameter)**Format:** application/json

## 1. Overview

The Access Controls API provides **read-only** access to employee-level permission matrices in FieldRoutes. Each record maps an employee to a comprehensive set of access control flags covering scheduling, customer management, billing, reporting, and more. Employees may use a named **Access Control Profile** (shared preset) or have a **custom per-user profile** (`accessControlProfileID = 0`).

Common use-cases include:

- Auditing which employees have administrator privileges or access to sensitive financial settings.
- Synchronising FieldRoutes permissions with an external identity or HR system.
- Building a dashboard that displays permission differences across offices or teams.

**Tip**
    Use the `includeData=1` parameter on the search endpoint to retrieve full permission records in a single round-trip instead of fetching each employee individually.
  

## 2. Authentication

Every request must include a valid **API key pair**. You can supply credentials either as HTTP headers (recommended) or as POST body parameters.

### Header Authentication (recommended)

```
# Pass credentials in request headers
POST /api/accessControl/search HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json
```

### Parameter Authentication

```
# Alternatively, include credentials in the POST body
POST /api/accessControl/search HTTP/1.1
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

The following fields are returned in full Access Controls records. All permission fields are integers where `1` = enabled and `0` = disabled unless otherwise noted.

| Field | Type | Description |
| --- | --- | --- |
| `employeeID` | int | Primary key. The employee this access control record belongs to. |
| `accessControlProfileID` | int | `0` = custom per-user profile; otherwise the ID of a named Access Control Profile. |
| `accessControlProfileName` | string | Name of the access control profile (only populated when using a preset profile). |
| Admin |
| `admin` | int | Administrator access. |
| `adminMessage` | int | Admin Messages. |
| `editPreferences` | int | Adjust Preferences. |
| Scheduling |
| `viewOwnRoutes` | int | View Own Routes. |
| `viewOtherRoutes` | int | View Other's Routes. |
| `editOwnRoutes` | int | Edit Own Routes. |
| `editOtherRoutes` | int | Edit Other's Routes. |
| `createRoutes` | int | Create Routes. |
| `deleteRoutes` | int | Delete Routes. |
| `lockUnlockRoutes` | int | Lock/Unlock Routes. |
| `scheduleOnLockedRoutes` | int | Schedule On Locked Routes. |
| `scheduleOwn` | int | Schedule Appointments. |
| `cancelOwn` | int | Cancel Own Appointments. |
| `editOthers` | int | Edit Other's Appointments. |
| `canUnlockAppointments` | int | Unlock Other's Appointments. |
| `intelligentRouting` | int | Intelligent Routing. |
| `editMap` | int | Assign Map Pages. |
| `viewProdValue` | int | View Production Value. |
| `useTechRoutesStructures` | int | Use Structures/Trend Reporting. |
| Users |
| `viewUsers` | int | View Users. |
| `addUsers` | int | Add Users. |
| `editUsers` | int | Edit Users. |
| `viewTechs` | int | View Techs. |
| `addTechs` | int | Add Techs. |
| `editTechs` | int | Edit Techs. |
| `viewSalesmen` | int | View Sales Reps. |
| `addSalesmen` | int | Add Sales Reps. |
| `editSalesmen` | int | Edit Sales Reps. |
| `viewOwnTimeSheet` | int | View Own Time Sheet. |
| `viewOtherTimeSheet` | int | View Other Time Sheets. |
| `editOwnTimeSheet` | int | Edit Own Time Sheet. |
| `editOtherTimeSheet` | int | Edit Other Time Sheets. |
| `overrideTimeClockRestrictions` | int | Override Time Clock Restrictions. |
| `canSpyOnReps` | int | Rep Spy (SalesRoutes). |
| `editTeams` | int | Edit Teams. |
| `viewEmployeeFinancialSettings` | int | View Employee Financial Settings. |
| `editEmployeeFinancialSettings` | int | Edit Employee Financial Settings. |
| `editExternalAppointmentNotes` | int | Edit External Appointment Notes on Customer Card. |
| Tasks |
| `viewOwnTasks` | int | View Own Tasks. |
| `viewOtherTasks` | int | View Other Tasks. |
| `editOwnTasks` | int | Edit Own Tasks. |
| `editOtherTasks` | int | Edit Other Tasks. |
| `viewAlerts` | int | View Alerts. |
| Transactions |
| `viewTransactions` | int | View Transactions. |
| `addCharge` | int | Add Charges. |
| `applyPayment` | int | Apply Payments. |
| `editTransactions` | int | Edit Transactions. |
| `processRefunds` | int | Refund Payments. |
| `deleteInvoice` | int | Delete Invoices. |
| `createCoupon` | int | Create Coupon. |
| `invoiceNegativeItem` | int | Negative Charges. |
| `editCreditMemos` | int | Add/Edit Credit Memos. |
| `closedMonthAppointmentCompletion` | int | Complete appointment when period is locked. |
| Account |
| `createCustomers` | int | Create Customers. |
| `viewOwnCustomers` | int | View Own Customers. |
| `viewOtherCustomers` | int | View Other Customers. |
| `editOwnCustomers` | int | Edit Own Customers. |
| `editOtherCustomers` | int | Edit Other Customers. |
| `toggleCustomerStatus` | int | Freeze/Unfreeze Customers. |
| `editRedNotes` | int | Edit Red Notes. |
| Subscriptions |
| `editCancellationDates` | int | Edit Cancellation Date/Reason. |
| `toggleSubscriptionStatus` | int | Freeze/Unfreeze Subscriptions. |
| `viewOwnSubscriptions` | int | View Own Subscriptions. |
| `viewOtherSubscriptions` | int | View Other Subscriptions. |
| `editOwnSubscriptions` | int | Edit Own Subscriptions. |
| `editOtherSubscriptions` | int | Edit Other Subscriptions. |
| `accessSentricon` | int | Can Access Sentricon. |
| Sales |
| `editOwnSalesRep` | int | Edit Own Sales Rep. |
| `editOtherSalesRep` | int | Edit Other Sales Rep. |
| `viewLeaderBoardsAllOffices` | int | View Leaderboards of All Offices. |
| `createCustomersFromMobile` | int | Create Customers on Mobile. |
| Leads |
| `viewOwnLeads` | int | View Own Leads. |
| `viewOtherLeads` | int | View Other Leads. |
| `editOwnLeads` | int | Edit Own Leads. |
| `editOtherLeads` | int | Edit Other Leads. |
| Billing |
| `assignBillingAccount` | int | Assign Billing Account. |
| `viewOwnBilling` | int | View Own Billing. |
| `viewOtherBilling` | int | View Other Billing. |
| `editOwnBilling` | int | Edit Own Billing. |
| `editOtherBilling` | int | Edit Other Billing. |
| `addOwnBilling` | int | Add Own Billing. |
| `addOtherBilling` | int | Add Other Billing. |
| `approveForms` | int | Approve Forms. |
| `editConveniencePayments` | int | Create/Edit Convenience Payments. |
| Pricing |
| `viewOwnInvoices` | int | View Own Invoices. |
| `viewOtherInvoices` | int | View Other Invoices. |
| `editTaxable` | int | Edit Tax Settings. |
| `hideCommercialPricing` | int | Hide Commercial Price on Mobile. |
| `hideResidentialPricing` | int | Hide Residential Price on Mobile. |
| `ignoreMinInitial` | int | Ignore Min Initial Charge. |
| `ignoreMinRecurring` | int | Ignore Min Recurring Charge. |
| `ignoreMinContractValue` | int | Ignore Min Contract Value. |
| Reports |
| `viewSalesmanReports` | int | View Sales Overview. |
| `viewDetailedSalesReports` | int | View Sales Details. |
| `viewOfficeReports` | int | View Office Reports. |
| `viewCustomReports` | int | View Custom Reports. |
| `viewCustomerReport` | int | View Customer Report. |
| `viewDashboard` | int | View Dashboard. |
| `salesroutesBaseballRevenue` | int | Sales Leaderboard Revenue. |
| `serviceNotificationApproval` | int | Service Notification Approval. |
| `viewDisbursementsReport` | int | View Disbursements Report. |
| `viewArOversightReport` | int | View AR Oversight Report. |
| Widgets |
| `activeCustomersWidget` | int | Active Customers. |
| `subscriptionTypesWidget` | int | Active Subscriptions. |
| `cancelReasonsWidget` | int | Cancellation Reasons. |
| `monthlyServicesWidget` | int | Monthly Services. |
| `starRatingWidget` | int | Technician Ratings. |
| `collectionsWidget` | int | Collections Percentage. |
| `completionPercentageWidget` | int | Completion Percentage. |
| `regularStopsPerRouteWidget` | int | Stops Per Route. |
| `aPayCustomersWidget` | int | Autopay Percentage. |
| `accountAgeWidget` | int | Receivables Aging. |
| `paymentBreakdownWidget` | int | Payment Types. |
| `averageRatesWidget` | int | Average Rates. |
| `averageContractValuesWidget` | int | Average Contract Values. |
| `customerAgeWidget` | int | Average Customer Age. |
| `customerSourcesWidget` | int | Subscription Sources. |
| `extraCardsWidget` | int | Frozen with Account. |
| `monthlyBillingWidget` | int | Recurring Billing. |
| `debitBalanceWidget` | int | Debit Balance. |
| `revenueByServiceTypeWidget` | int | Revenue by Service. |
| `revenueByMonthWidget` | int | Revenue by Month. |
| `recurringAnnualRevenueWidget` | int | Recurring Annual Revenue. |
| Area Management |
| `viewAssignmentLayers` | int | View Assignment Layers. |
| `editAnyBoundaryRegion` | int | Edit Any Boundary Region. |
| `editBoundaryRegionInManagedArea` | int | Edit Boundaries In Managed Area. |
| `editAnyAssignmentRegion` | int | Edit Any Assignment Region. |
| `editAssignmentRegionInManagedArea` | int | Edit Regions In Managed Area. |
| `viewReportingLayers` | int | View Reporting Layers. |
| `editOwnReportingRegions` | int | Edit Own Reporting Regions. |
| `editOtherReportingRegions` | int | Edit Other Reporting Regions. |
| `viewDataLayers` | int | View Data Layers. |
| `editOwnDataLayers` | int | Edit Own Data Layers. |
| `editOtherDataLayers` | int | Edit Other Data Layers. |
| `viewDoorKnockSystemLayer` | int | View Door Knock System Layer. |
| `viewCustomerSystemLayer` | int | View Customer System Layer. |
| FieldRoutes Mobile |
| `viewFeedback` | int | View Feedback Menu Item. |
| `manualEquipmentScan` | int | Mark Equipment as Manually Inspected. |
| `mobileIgnoreMinContractLength` | int | Ignore Min Contract Length on Mobile. |
| `viewTimer` | int | View Timer Menu Item. |
| `viewSalesFeed` | int | View Sales Feed Menu Item. |
| `overrideCustomerRequirements` | int | Override Payment & Agreement Schedule Requirements. |
| Financial Reports |
| `viewBillingByServiceType` | int | View Billing By Service Type. |
| `viewPaymentsByServiceType` | int | View Payment By Service. |
| `viewForecastReport` | int | View Forecast Report. |
| `viewTechCollections` | int | View Tech Collections. |
| `viewSalesCollections` | int | View Sales Collections. |
| Financial Actions |
| `viewAutoPayBalances` | int | View Autopay Balances. |
| `runAutoPayBalances` | int | Edit/Actions Autopay Balances. |
| `viewAccountsReceivable` | int | View Accounts Receivable. |
| `runAccountsReceivable` | int | Edit/Actions Accounts Receivable. |
| `viewAccountsWithCredits` | int | View Accounts With Credits. |
| `runAccountsWithCredits` | int | Edit/Actions Accounts With Credits. |
| `viewPaymentHistory` | int | View Payments History. |
| `actionOnPaymentHistory` | int | Edit/Actions Payments History. |
| `viewConsolidateInvoices` | int | View Consolidated Invoices. |
| `actionOnConsolidateInvoices` | int | Edit/Actions Consolidated Invoices. |
| `viewCollections` | int | View Collections. |
| `actionOnCollections` | int | Edit/Actions Collections. |
| `actionOnDisbursements` | int | Edit/Actions Disbursements. |
| `viewStoredCards` | int | View Stored Cards. |
| `actionOnStoredCards` | int | Edit/Actions Stored Cards. |
| `viewPaymentBatches` | int | View Payment Batches. |
| `actionOnPaymentBatches` | int | Edit/Actions Payment Batches. |
| `viewPrepaymentBatches` | int | View Prepayments. |
| `actionOnPrepaymentBatches` | int | Edit/Actions Prepayments. |
| Metadata |
| `dateUpdated` | datetime | Timestamp when the access control matrix was last updated. |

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
  "endpoint": "accessControl",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "accessControlIDs": [101, 102],
  "propertyName": "accessControlIDs"
}}
```

**Response with includeData = 1**
    When `includeData` is set to `1`, the response includes all fields shown above, plus the following additional properties.
  

```
{
  // ... all standard fields above ...
  "accessControlIDsNoDataExported": [],
  "accessControls": [
    {
      "employeeID": "101",
      /* ... full record fields per data model ... */
    }
  ],
  "propertyNameData": "accessControls"
}}
```

| HTTP Status | Scenario |
| --- | --- |
| `401` | `authenticationKey` or `authenticationToken` was not sent. |
| `403` | The key or token is invalid or expired, or your API key does not have permission to access this endpoint. |
| `400` | A required parameter is missing or has an invalid value. |
| `404` | Record not found for the supplied identifier. |
| `500` | Internal server error -- contact FieldRoutes support. |

## 7. Full Examples

### Example 1: Search for admin employees in an office

```
## Request
POST /api/accessControl/search HTTP/1.1
Host: mycompany.fieldroutes.com
Content-Type: application/json
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY

{
  "admin": 1,
  "officeID": 5,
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
  "endpoint": "accessControl",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "accessControlIDs": [101, 102],
  "propertyName": "accessControlIDs"
}}
```

### Example 2: Get access controls for a specific employee

```
## Request
POST /api/accessControl/get HTTP/1.1
Host: mycompany.fieldroutes.com
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY
Content-Type: application/json

{
  "employeeID": "101"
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
  "endpoint": "accessControl",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "accessControls": [
    {
      "employeeID": "101",
      /* ... full record ... */
    }
  ],
  "propertyName": "accessControls"
}}
```

### Example 3: Search employees by access control profile

```
## Request
POST /api/accessControl/search HTTP/1.1
Host: mycompany.fieldroutes.com
Content-Type: application/json
authenticationToken: YOUR_AUTH_TOKEN
authenticationKey:   YOUR_AUTH_KEY

{
  "accessControlProfileIDs": [1, 2]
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
  "endpoint": "accessControl",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 2,
  "accessControlIDs": [101, 102],
  "propertyName": "accessControlIDs"
}}
```
