---
title: "Swagger Specification"
slug: "documentation-swagger-swagger-specification"
updated: 2026-10-16T22:30:03Z
published: 2026-10-16T22:30:03Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/documentation-swagger-swagger-specification"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Swagger Specification

## 3. Swagger Specification

POST
    /api/documentation/swagger

The primary entry point. Assembles and returns a complete Swagger 2.0 specification object for the entire FieldRoutes API.

### Parameters

This action accepts no additional parameters beyond authentication credentials.

### Response Structure

| Field | Type | Description |
| --- | --- | --- |
| `swagger` | string | Swagger version. Always `"2.0"`. |
| `schemes` | array | Supported protocols. Always `["https"]`. |
| `basePath` | string | API base path. Always `"/api"`. |
| `host` | string | Default host placeholder: `"subdomain.fieldroutes.com"`. |
| `info` | object | API metadata (version, title, description). |
| `paths` | object | All API path definitions keyed by URL path. |
| `definitions` | object | All schema/object definitions. |
| `securityDefinitions` | object | Authentication scheme definitions. |

### Example Response (abbreviated)

```
{
  "swagger": "2.0",
  "schemes": ["https"],
  "basePath": "/api",
  "host": "subdomain.fieldroutes.com",
  "info": {
    "version": "1.0",
    "title": "FieldRoutes",
    "description": "Access your office's data in powerful ways..."
  },
  "paths": { /* ... all endpoint paths ... */ },
  "definitions": { /* ... all object schemas ... */ },
  "securityDefinitions": { /* ... auth schemes ... */ }
}
```
