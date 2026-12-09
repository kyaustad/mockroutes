---
title: "Delete"
slug: "bundle-subscriptions-delete"
updated: 2026-10-16T22:29:57Z
published: 2026-10-16T22:29:57Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/bundle-subscriptions-delete"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Delete

## 8. Delete

POST
    /api/bundleSubscription/delete

Permanently removes a bundle subscription record. The deletion is performed by looking up the underlying `subscriptionID` and removing the bundle link row.

**Irreversible**
    Delete operations cannot be undone. Verify the target record before calling this endpoint.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `bundleSubscriptionID` | int | Yes | Primary key of the bundle subscription to delete. Must exist and belong to an office authorized by your API credentials. |

### Business Rules

- The `bundleSubscriptionID` must exist and the underlying subscription must belong to an authorized office.
- **Child bundles must be deleted first.** If the target bundle subscription has child bundles (other bundle subscriptions that reference it as their `parentBundleID`), the delete request is rejected. You must delete all child bundles before deleting the parent.
- The error message will indicate how many child bundles exist.

**Delete Order Matters**
    When removing a bundle hierarchy, always delete leaf (child) bundle subscriptions first, then work up to the root parent. Attempting to delete a parent that still has children will fail.
  

### Response

```
// Success:
{
  "success": true
}

// Failure (child bundles exist):
{
  "success": false,
  "error":   "Cannot delete bundle subscription 201 because it has 2 child bundle(s). Delete child bundles first."
}
```
