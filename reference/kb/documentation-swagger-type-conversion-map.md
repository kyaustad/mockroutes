---
title: "Type Conversion Map"
slug: "documentation-swagger-type-conversion-map"
updated: 2026-10-16T22:30:03Z
published: 2026-10-16T22:30:03Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/documentation-swagger-type-conversion-map"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Type Conversion Map

## 5. Type Conversion Map

The specification maps FieldRoutes field types to Swagger/OpenAPI types as follows.

| FieldRoutes Type | Swagger Type | Swagger Format |
| --- | --- | --- |
| `int` | integer | `int32` |
| `date` | string | `date` |
| `datetime` | string | `string` |
| `time` | string | `string` |
| `float` | number | `float` |
| `double` | number | `double` |
| `decimal` | number | `double` |

**Passthrough Types**
    Types not listed in this table (e.g., `string`, `boolean`, `array`, `object`) are passed through to Swagger unchanged.
