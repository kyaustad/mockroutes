---
title: "Entity Types"
slug: "generic-flag-assignments-entity-types"
updated: 2026-10-16T22:30:04Z
published: 2026-10-16T22:30:04Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/generic-flag-assignments-entity-types"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Entity Types

## 4. Entity Types

The `type` field determines which kind of business entity the flag is assigned to. Each type code maps to a specific table and primary key for validation.

| Type Code | Entity | Source Table | Primary Key | Description |
| --- | --- | --- | --- | --- |
| `CUST` | Customer | `customers` | `customerID` | Assign flags to customer records for segmentation, marketing, and operational tagging. |
| `APPT` | Appointment | `appointments` | `appointmentID` | Tag individual service appointments with operational or scheduling flags. |
| `SUBS` | Subscription | `serviceSubscriptions` | `subscriptionID` | Apply flags to service subscriptions for contract or billing categorization. |
| `EQAS` | Equipment | `equipments` | `equipmentID` | Flag equipment items for maintenance tracking, compliance, or inventory management. |
| `REGN` | Region | `regions` | `regionID` | Assign regional flags for geographic categorization and territory management. |

**Validation**
    When creating or modifying a flag assignment, the API validates that the specified `entityID` exists in the corresponding table and belongs to one of the offices associated with your API credentials. If validation fails, the request is rejected with an error.
