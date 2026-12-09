---
title: "Using dataLink API"
slug: "using-datalink"
updated: 2026-10-29T16:50:52Z
published: 2026-10-29T16:50:52Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/using-datalink"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Using dataLink API

FR
    FieldRoutes

# Using dataLink

Attach arbitrary metadata to any FieldRoutes model — explicitly via the dataLink endpoint or implicitly during any create/update call.

**Version:** v1**Base URL:** https://<your-subdomain>.fieldroutes.com/api**Method:** POST (all endpoints)**Format:** application/json

## 1. Overview

**dataLink** is a flexible metadata attachment system. It lets you store any JSON object ("blob") against a FieldRoutes entity — a customer, ticket, subscription, appointment, or dozens of other models — without requiring schema changes on your end or FieldRoutes's end.

dataLink works with any model that is backed by a real database table and has its own single integer primary key (e.g., `customerID`, `ticketID`). Models that are **virtual or aggregate** — built by combining data from multiple underlying tables — do not qualify, because they lack a stable unique identifier to use as `dataLinkKey`. Currently `customerFlag` is the only model in this category. See [Valid dataLinkType Values](/apidocs/using-datalink#datalinktype) for details.

Each dataLink record binds together three things:

- **dataLinkType** — which kind of FieldRoutes model this belongs to (e.g., `"customer"`)
- **dataLinkKey** — the FieldRoutes primary-key ID of the specific record (e.g., `customerID = 280`)
- **dataLink** — the JSON object containing whatever metadata you want to store

Optionally, you can assign a **dataLinkAlias** — your own external identifier (e.g., a UUID from your system). This makes it easy to look up FieldRoutes entities by your own IDs without having to store FieldRoutes IDs on your side.

**One dataLink per entity**
    The combination of `dataLinkType + dataLinkKey` is unique — there can only be one dataLink record per
    FieldRoutes entity. Use the `dataLink` JSON blob itself to store multiple fields of metadata.
  

### Two ways to use dataLink

| Method | When to use | How it works |
| --- | --- | --- |
| **Explicit** | Attach metadata to an entity that already exists in FieldRoutes | Call `POST /api/dataLink/create` with the known `dataLinkKey` |
| **Implicit** | Attach metadata at the same time as creating or updating any model | Include a nested `dataLink` object in your `customer/create`, `ticket/create`, etc. request |

## 2. Core Fields

| Field | Type | Required? | Description |
| --- | --- | --- | --- |
| `dataLinkID` | int | auto | Primary key assigned by FieldRoutes. Returned on create. Use for direct lookups and updates. |
| `dataLinkType` | string | required | The FieldRoutes model type the dataLink belongs to (e.g., `"customer"`, `"ticket"`). See [valid values](/apidocs/using-datalink#datalinktype). |
| `dataLinkKey` | int | required for create | The FieldRoutes primary-key ID of the entity (e.g., `customerID`, `ticketID`). Together with `dataLinkType`, this uniquely identifies the record. |
| `dataLinkAlias` | string | optional | Your external identifier for this entity (e.g., a UUID from your CRM). Used as an alternative lookup key alongside `dataLinkType`. Does not need to be globally unique. |
| `dataLink` | JSON | required for create | A free-form JSON object containing whatever metadata you want to store. Can hold any key/value structure. Stored as a serialized blob; not searchable by its contents. |
| `officeID` | int | auto | Set automatically from the authenticated session. All dataLink records are scoped to an office. |
| `dateCreated` | datetime | auto | Timestamp when the record was first created. |
| `dateUpdated` | datetime | auto | Timestamp of the most recent update. Useful for delta-sync patterns. |

## 3. Valid dataLinkType Values

The `dataLinkType` must match a valid FieldRoutes model name. The full list of accepted values is below.

**customerFlag is not supported**
    Passing `"customerFlag"` as `dataLinkType` will always return an error:
    *"Customer Flags can't create a dataLink."*
      
  

    **Why:** `customerFlag` is a *virtual aggregate model* — it is not backed by a
    single database table. Its data is assembled at query time via a UNION across eight separate sources
    (generic flag assignments, boolean columns on the `customers` table, the `customerFlags`
    table, and the `stageUpdates` table). Because no single integer uniquely identifies one flag record
    for a customer, there is no valid value to use as `dataLinkKey`, which the dataLink table requires
    for its unique constraint on `(dataLinkType, dataLinkKey)`.
      
  

    All other model types in the list below are backed by real tables with dedicated auto-increment primary keys
    and fully support dataLink.
  

| dataLinkType value | dataLinkType value | dataLinkType value |
| --- | --- | --- |
| `subscription` | `unit` | `cancellationReason` |
| `customer` | `timeClock` | `additionalContact` |
| `ticket` | `timeClockCategory` | `appointmentCancellationReason` |
| `appointment` | `region` | `appointmentRescheduleReason` |
| `employee` | `task` | `customerSource` |
| `serviceType` | `employeeLocation` | `appliedPayment` |
| `payment` | `form` | `disbursement` |
| `contract` | `product` | `disbursementItem` |
| `review` | `appointmentReminder` | `chargeback` |
| `note` | `paymentProfile` | `diagram` |
| `changelog` | `office` | `ticketItem` |
| `document` | `door` | `servicePlan` |
| `route` | `knock` | `servicePlanRound` |
| `spot` | `chemical` | `reserviceReason` |
| `genericFlag` | `chemicalUse` | `skill` |
| `genericFlagAssignment` | `group` | `routeTemplate` |
| `team` | `insect` | `contactType` |
| `accessControl` | `location` | `collectionStage` |
| `glAccount` | `applicationMethod` | `paymentPriority` |
| `onMyWayNotification` | `license` | `bundleSubscription` |
| `compassCustomer` |  |  |

## 4. Create a dataLink (Explicit)

Use this endpoint when you want to attach metadata to a FieldRoutes entity that already exists. You must know the entity's FieldRoutes ID (`dataLinkKey`) before calling create.

POST
    /api/dataLink/create

### Parameters

| Parameter | Type | Required? | Description |
| --- | --- | --- | --- |
| `dataLinkType` | string | required | The model type to attach this metadata to (e.g., `"customer"`). |
| `dataLinkKey` | int | required | The FieldRoutes primary-key ID of the entity. |
| `dataLink` | JSON | required | The metadata object to store. Any valid JSON object is accepted. |
| `dataLinkAlias` | string | optional | Your external identifier for this entity. Used for alias-based lookups later. |

### Response

Returns the `dataLinkID` (integer) of the newly created record.

### Example — Create a dataLink for an existing customer

```
POST /api/dataLink/create
Content-Type: application/json

{
  "dataLinkKey": 280,
  "dataLinkType": "customer",
  "dataLinkAlias": "a1b2c3d4-e5f6-7890-abcd-ef1234567890",
  "dataLink": {
    "syncStatus": "pending",
    "externalSystem": "Salesforce",
    "lastSyncedAt": "2026-04-16T10:00:00Z"
  }
}

// Response
{
  "dataLinkID": 1042
}
```

**One dataLink per entity**
    Attempting to create a second dataLink for the same `dataLinkType + dataLinkKey` combination will
    return an error: *"Unable to create dataLink item, dataLinkKey and dataLinkType already exists."*
    Use `dataLink/update` instead.
  

## 5. Search dataLinks

Returns a list of matching `dataLinkID`s. Combine filters to narrow the result set. The most common patterns are searching by **Key + Type** or **Alias + Type**.

POST
    /api/dataLink/search

### Search Parameters

| Parameter | Type | Description |
| --- | --- | --- |
| `dataLinkID` | int | Find a single dataLink by its primary key. |
| `dataLinkIDs` | int[] | Find multiple dataLinks by a list of IDs. |
| `dataLinkKey` | int | The FieldRoutes entity ID. Best used together with `dataLinkType`. |
| `dataLinkType` | string | Filter by model type. Required when searching by `dataLinkKey` or `dataLinkAlias`. |
| `dataLinkAlias` | string | Your external identifier. Best used together with `dataLinkType`. |
| `officeIDs` | int[] | Filter by office. Pass `[0]` to search across all accessible offices. |
| `dateUpdated` | datetime | Filter records updated on or after this timestamp. Useful for delta-sync. |
| `includeData` | int | Pass `1` to include full record data in the response (not just IDs). |

### Example — Find by Key + Type

```
POST /api/dataLink/search
Content-Type: application/json

{
  "dataLinkKey": 280,
  "dataLinkType": "customer",
  "includeData": 1
}

// Response
{
  "ids": [1042],
  "data": {
    "1042": {
      "dataLinkID": 1042,
      "dataLinkKey": 280,
      "dataLinkType": "customer",
      "dataLinkAlias": "a1b2c3d4-e5f6-7890-abcd-ef1234567890",
      "dataLink": { "syncStatus": "pending", "externalSystem": "Salesforce" },
      "dateCreated": "2026-04-16 10:00:00",
      "dateUpdated": "2026-04-16 10:00:00"
    }
  }
}
```

### Example — Find by Alias + Type

```
POST /api/dataLink/search
Content-Type: application/json

{
  "dataLinkAlias": "a1b2c3d4-e5f6-7890-abcd-ef1234567890",
  "dataLinkType": "customer"
}
```

### Example — Delta sync (records updated since last poll)

```
POST /api/dataLink/search
Content-Type: application/json

{
  "dataLinkType": "customer",
  "dateUpdated": "2026-04-15 00:00:00",
  "includeData": 1
}
```

## 6. Update a dataLink

Update supports three different lookup strategies. Use whichever identifier you have available. If the record does not exist when using Key + Type or Alias + Type, the API will automatically create it (upsert behavior).

POST
    /api/dataLink/update

### Lookup Strategy 1 — By dataLinkID (most direct)

| Parameter | Type | Required? | Description |
| --- | --- | --- | --- |
| `dataLinkID` | int | required | The dataLink primary key returned from create or search. |
| `dataLink` | JSON | optional | New metadata blob to replace the existing one. |
| `dataLinkAlias` | string | optional | Update the alias to a new value. |

```
POST /api/dataLink/update
Content-Type: application/json

{
  "dataLinkID": 1042,
  "dataLink": {
    "syncStatus": "complete",
    "lastSyncedAt": "2026-04-16T14:30:00Z"
  }
}
```

### Lookup Strategy 2 — By dataLinkKey + dataLinkType

| Parameter | Type | Required? | Description |
| --- | --- | --- | --- |
| `dataLinkKey` | int | required | The FieldRoutes entity ID. |
| `dataLinkType` | string | required | The model type. |
| `dataLink` | JSON | optional | New metadata blob. |
| `dataLinkAlias` | string | optional | Set or update the alias. |

```
POST /api/dataLink/update
Content-Type: application/json

{
  "dataLinkKey": 280,
  "dataLinkType": "customer",
  "dataLink": { "syncStatus": "complete" }
}
```

### Lookup Strategy 3 — By dataLinkAlias + dataLinkType

| Parameter | Type | Required? | Description |
| --- | --- | --- | --- |
| `dataLinkAlias` | string | required | Your external identifier. |
| `dataLinkType` | string | required | The model type. |
| `dataLink` | JSON | optional | New metadata blob. |

```
POST /api/dataLink/update
Content-Type: application/json

{
  "dataLinkAlias": "a1b2c3d4-e5f6-7890-abcd-ef1234567890",
  "dataLinkType": "customer",
  "dataLink": { "syncStatus": "complete" }
}
```

**Upsert behavior**
    When using Key + Type or Alias + Type, if no matching record is found the API will create a new dataLink
    rather than returning an error. This makes update safe to call without first checking existence.
  

## 7. Delete a dataLink

Remove a dataLink record using any of the three identifier strategies. At least one identifier must be provided. When using Key or Alias alone, `dataLinkType` must also be provided.

POST
    /api/dataLink/delete

### Example — Delete by dataLinkID

```
POST /api/dataLink/delete
Content-Type: application/json

{
  "dataLinkID": 1042
}
```

### Example — Delete by Key + Type

```
POST /api/dataLink/delete
Content-Type: application/json

{
  "dataLinkKey": 280,
  "dataLinkType": "customer"
}
```

### Example — Delete by Alias + Type

```
POST /api/dataLink/delete
Content-Type: application/json

{
  "dataLinkAlias": "a1b2c3d4-e5f6-7890-abcd-ef1234567890",
  "dataLinkType": "customer"
}
```

## 8. Implicit dataLink on Model Create / Update

Rather than making a separate `dataLink/create` call after creating a FieldRoutes entity, you can embed the `dataLink` object directly in the create or update payload of any supported model. The API will create (or update) the dataLink record automatically using the entity's new ID as the `dataLinkKey`.

**How it works under the hood**
    On create: the entity is written first, the returned ID becomes the `dataLinkKey`, and then
    the dataLink is created.  

    On update: the entity is updated first, and then the dataLink is created or updated for that entity.
  

### Structure of the embedded dataLink object

When passing a dataLink inline, the outer `dataLink` key is a wrapper object. Inside it, `dataLink` (nested) holds the actual metadata blob, and `dataLinkAlias` is optional. The `dataLinkType` is inferred automatically from the endpoint you are calling.

| Field (inside the nested dataLink object) | Type | Required? | Description |
| --- | --- | --- | --- |
| `dataLink` (nested) | JSON | required | The metadata blob to store. |
| `dataLinkAlias` | string | optional | Your external identifier for this entity. |

### Example — Create a customer and attach metadata in one call

```
POST /api/customer/create
Content-Type: application/json

{
  "fname": "Susan",
  "lname": "Turner",
  "address": "124 Service Address St",
  "city": "Naples",
  "state": "FL",
  "zip": "34112",
  "phone1": "5812314568",
  "officeID": 2,
  "dataLink": {
    "dataLinkAlias": "a1b2c3d4-e5f6-7890-abcd-ef1234567890",
    "dataLink": {
      "externalSystem": "Salesforce",
      "crmContactID": "SF-00123",
      "createdAt": "2026-04-16"
    }
  }
}

// Response — customerID is returned; dataLink created automatically
{
  "customerID": 5821
}
```

### Example — Update an existing customer and update its metadata

```
POST /api/customer/update
Content-Type: application/json

{
  "customerID": 5821,
  "fname": "Susan",
  "dataLink": {
    "dataLinkAlias": "a1b2c3d4-e5f6-7890-abcd-ef1234567890",
    "dataLink": {
      "syncStatus": "complete",
      "lastSyncedAt": "2026-04-16T14:30:00Z"
    }
  }
}
```

**Alias uniqueness on create**
    If you pass a `dataLinkAlias` during a model create and that alias is already attached to a
    different entity, the entire create request will be rejected. Verify your alias is not already in use
    before calling create.
  **Alias uniqueness on update**
    If you pass a `dataLinkAlias` during a model update and that alias already belongs to a
    *different* entity, the update request will be rejected. If the alias belongs to the same entity
    being updated, it is allowed.
  

## 9. Retrieving dataLink Data with Model Searches

When searching any supported model (e.g., `customer/search`, `ticket/search`), you can request that each returned entity have its dataLink record nested inline by passing `"dataLink": 1` in the search request.

### Example — customer/search with dataLink included

```
POST /api/customer/search
Content-Type: application/json

{
  "status": 1,
  "dataLink": 1,
  "includeData": 1
}

// Each customer object in the response will contain a nested "dataLink" key
{
  "5821": {
    "customerID": 5821,
    "fname": "Susan",
    "lname": "Turner",
    // ... other customer fields ...
    "dataLink": {
      "dataLinkID": 1042,
      "dataLinkAlias": "a1b2c3d4-e5f6-7890-abcd-ef1234567890",
      "dataLink": { "syncStatus": "complete" },
      "dateUpdated": "2026-04-16 14:30:00"
    }
  }
}
```

Customers that have no dataLink attached will have a `null` value for the `dataLink` key.

## 10. Lookup Combination Reference

The table below shows which identifier combinations are valid for each operation. **Type** always refers to `dataLinkType`.

| Identifier(s) supplied | Create | Search | Update | Delete |
| --- | --- | --- | --- | --- |
| `dataLinkID` only | — | ✓ | ✓ | ✓ |
| `dataLinkIDs` (array) | — | ✓ | — | — |
| `dataLinkKey` + `dataLinkType` | ✓ (required) | ✓ | ✓ (upsert) | ✓ |
| `dataLinkAlias` + `dataLinkType` | — | ✓ | ✓ (upsert) | ✓ |
| `dataLinkType` only | — | ✓ (returns all of that type) | — | — |
| `dataLinkKey` only (no type) | — | ✓ | — | — |

**Always pair Key or Alias with Type for write operations**
    For update and delete, providing `dataLinkKey` or `dataLinkAlias` without
    `dataLinkType` will return an error. `dataLinkType` is needed to resolve
    which record to target.
  

## 11. Common Errors

| Error message | Cause | Resolution |
| --- | --- | --- |
| *"dataLinkKey is required"* | Called `dataLink/create` without providing `dataLinkKey`. | Include the FieldRoutes entity ID as `dataLinkKey`. |
| *"dataLinkType is required"* | `dataLinkType` was omitted. | Provide a valid `dataLinkType` value from the supported list. |
| *"dataLinkType 'X' is not a valid model"* | The supplied type is not a recognized FieldRoutes model. | Check spelling and refer to the [valid values list](/apidocs/using-datalink#datalinktype). |
| *"Customer Flags can't create a dataLink"* | `dataLinkType` was set to `"customerFlag"`. | This model type does not support dataLink. Choose a different model. |
| *"The Alias 'X' already exists for the Y model"* | The `dataLinkAlias` is already in use by a different entity of the same type. | Use a unique alias, or omit `dataLinkAlias` if not required. |
| *"Unable to create dataLink item, dataLinkKey and dataLinkType already exists"* | A dataLink already exists for this `dataLinkKey + dataLinkType` combination. | Use `dataLink/update` instead of `dataLink/create`. |
| *"dataLinkID 'X' does not belong to office 'Y'"* | The `dataLinkID` was found but belongs to a different office than the authenticated session. | Verify you are using the correct credentials and `dataLinkID`. |
| *"dataLinkKey or a dataLinkAlias is required"* | Called update or delete with only `dataLinkType` — no identifier to resolve which record. | Add `dataLinkKey`, `dataLinkAlias`, or `dataLinkID`. |
