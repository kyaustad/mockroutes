---
title: "Condition Images"
slug: "conditions-condition-images"
updated: 2026-10-16T22:29:59Z
published: 2026-10-16T22:29:59Z
canonical: "https://knowledgebase.fieldroutes.com/apidocs/conditions-condition-images"
stale: true
---

> ## Documentation Index
> Fetch the complete documentation index at: https://knowledgebase.fieldroutes.com/llms.txt
> Use this file to discover all available pages before exploring further.

# Condition Images

## 11. Condition Images

Photos attached to a condition (e.g., a photo of the pest evidence) are uploaded through one of two paths: standard **multipart/form-data** file upload, or **Base64-encoded** payload for integrations that cannot produce multipart requests.

### 11.1 Upload Image (Multipart)

POST
    /api/condition/createImage

Uploads an image file for a condition using `multipart/form-data`. The file must be sent under the form field name `uploadFile`.

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `conditionID` | int | Yes | Primary key of the condition to attach the image to. |
| `uploadFile` | file | Yes | The image file itself, sent as a multipart form field named `uploadFile`. |
| `description` | string | No | Description for the image. |

### Response

```
{
  "success": true,
  "result": {
    "conditionImageID": 77,
    "imageLink":        "https://s3.amazonaws.com/.../photo.jpg?..."
  }
}
```

### 11.2 Upload Image (Base64)

POST
    /api/condition/createEncodedImage

Uploads an image using a Base64-encoded payload submitted through standard POST parameters — an alternative to the multipart `createImage` endpoint for integrations that cannot produce multipart requests.

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `conditionID` | int | Yes | Primary key of the condition to attach the image to. |
| `encodedFile` | string | Yes | Full Base64 representation of the image file. The server decodes and validates this value; if decoding fails the request is rejected. |
| `filename` | string | Yes | Desired filename for the upload, including the file extension (e.g., `photo.jpg`). **Only alphanumeric characters and dots are retained** — all other characters are stripped for security. |
| `description` | string | No | Description for the image. |

**Base64 Validation**
    The `encodedFile` value must be a valid Base64 string. If the server cannot decode it, the request fails with *"Could not decode Base64 file."*

### Response

```
{
  "success": true,
  "result": {
    "conditionImageID": 78,
    "imageLink":        "https://s3.amazonaws.com/.../photo.jpg?..."
  }
}
```
