---
title: "Update"
slug: "customer-flag-update"
updated: 2026-10-16T22:30:01Z
published: 2026-10-16T22:30:01Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/customer-flag-update"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Update

## 6. Update

POST
    /api/customerFlag/update

Sets or clears system-level flags on an existing customer. Pass `1` to set a flag or `0` to unset it. Only the flags included in the request are modified; omitted flags remain unchanged.

**Office Validation**
    The target customer must belong to one of the offices associated with your API credentials. Attempting to update a customer in another office will result in an error.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `customerID` | int | Yes | ID of the customer whose flags are being updated. |
| `paidInFull` | int | No | Pass `1` to set the Paid In Full flag, `0` to unset. |
| `termiteMonitoring` | int | No | Pass `1` to set the Switch Over flag, `0` to unset. |
| `purpleDragon` | int | No | Pass `1` to set the Purple Dragon flag, `0` to unset. |
| `salesmanAPay` | int | No | Pass `1` to set the Sales Rep APay flag, `0` to unset. |
| `prefersPaper` | int | No | Pass `1` to set the Prefers Paper flag, `0` to unset. |
| `pendingCancel` | int | No | Pass `1` to set the Pending Cancel flag, `0` to clear it. |
| `pendingCancelReasonID` | int | Cond. | Cancellation Reason ID. **Required** when setting `pendingCancel=1`. |
| `pendingCancelNotes` | string | No | Free-text notes for the pending cancellation. Only used when `pendingCancel=1`. |

### Business Rules

- The `customerID` must belong to an office associated with your API credentials.
- When setting `pendingCancel=1`, the `pendingCancelReasonID` parameter is required. Omitting it will raise an exception.
- When clearing `pendingCancel=0`, both the pending cancellation flag and its associated data are removed.
- `pendingCancelNotes` defaults to an empty string if not provided when setting pending cancel.
- Only the flags explicitly passed in the request are modified. Flags not included in the request are left unchanged on the customer.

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
  "requestAction": "update",
  "endpoint": "customerFlag",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 1,
  "result": 101,   // the customerID of the affected record
  "propertyName": "result"
}}
```
