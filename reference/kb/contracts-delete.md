---
title: "Delete"
slug: "contracts-delete"
updated: 2026-10-16T22:30:01Z
published: 2026-10-16T22:30:01Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/contracts-delete"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Delete

## 8. Delete

POST
    /api/contract/delete

Permanently removes a contract record from the database and deletes the associated PDF file from Amazon S3. This action cannot be undone.

**Irreversible**
    Delete operations permanently remove both the contract database record and the stored PDF document from S3. Verify the target contract before calling this endpoint. There is no soft-delete or recycle bin for contracts.
  

### Request Parameters

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `contractID` | int | Yes | The ID of the contract to delete. Must be a positive integer and belong to the office associated with your API credentials. |

### Business Rules

- The `contractID` must be a positive integer. Negative or zero values are rejected.
- The contract must belong to a customer in the office associated with your API credentials. Attempting to delete a contract from another office returns an ownership error.
- Both the database record and the S3 PDF file (named `{database}-contract-{contractID}.pdf`) are permanently deleted.
- If the S3 file deletion fails but the database record was already removed, the operation may partially succeed without an error being surfaced.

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
  "requestAction": "delete",
  "endpoint": "contract",
  "success": true,
  "processingTime": "12 milliseconds",
  "count": 0,
  "result": true,
  "propertyName": "result"
}}
```
