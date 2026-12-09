---
title: "Business Rules & Validation"
slug: "bundle-subscriptions-business-rules-amp-validation"
updated: 2026-10-16T22:29:57Z
published: 2026-10-16T22:29:57Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/bundle-subscriptions-business-rules-amp-validation"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Business Rules & Validation

## 10. Business Rules & Validation

The following rules are enforced across all mutating operations on this endpoint:

### Office Authorization

All entities referenced in a request (subscriptions, templates, parent bundles) must belong to an office included in your API credentials' authorized office set. Cross-office operations are not permitted.

### One Bundle per Subscription

A subscription can only be linked to one bundle at a time. The `create` method checks for existing bundle associations and rejects duplicates.

### Hierarchical Integrity

- A bundle cannot be its own parent (self-referential `parentBundleID` is rejected on update).
- Parent bundles must be deleted bottom-up: children first, then the parent.
- Setting `parentBundleID=0` on an update clears the parent, converting the entry to a root bundle.

### Allowed Values

| Field | Allowed Values |
| --- | --- |
| `isBundleBilling` | `0` (per-service billing) or `1` (consolidated bundle billing) |
| `parentBundleID` | `null` / `0` (root bundle) or a valid existing `bundleSubscriptionID` |

### Audit Fields

The `createdBy` and `updatedBy` fields are automatically populated from the authenticated user session. These cannot be overridden via the API.
