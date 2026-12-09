---
title: "Recommended Services"
slug: "conditions-recommended-services"
updated: 2026-10-16T22:29:59Z
published: 2026-10-16T22:29:59Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/conditions-recommended-services"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Recommended Services

## 10. Recommended Services

Each condition can be linked to one or more **recommended services** — service types (from `serviceTypes`) that would remediate the condition. These links power upsell workflows and reporting.

### 10.1 Get Recommended Services

POST
    /api/condition/getRecommendedServices

Returns the list of recommended services linked to a single condition.

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `conditionID` | int | Yes | Primary key of the condition. |

### Response

```
{
  "success": true,
  "result": [
    {
      "conditionServiceID": 501,   // primary key of the link record
      "conditionID":        1001,
      "serviceID":          42,    // foreign key to serviceTypes
      "details":            "Full perimeter termite treatment"
    }
  ]
}
```

### 10.2 Add a Recommended Service

POST
    /api/condition/createRecommendedService

Links an existing service type to a condition. Both the condition and the service must belong to an office associated with your API credentials.

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `conditionID` | int | Yes | Primary key of the condition. |
| `serviceID` | int | Yes | Foreign key to `serviceTypes`. Must belong to your office. |

### Response

```
{
  "success": true,
  "result":  true
}
```

### 10.3 Remove a Recommended Service

POST
    /api/condition/deleteRecommendedService

Removes a recommended-service link from a condition. The `conditionServiceID` you pass must belong to the supplied `conditionID` — the API verifies this to prevent cross-condition deletions.

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `conditionID` | int | Yes | Primary key of the condition. |
| `conditionServiceID` | int | Yes | Primary key of the condition-service link to remove. Must belong to `conditionID`. |

### Response

```
{
  "success": true,
  "result":  true
}
```
