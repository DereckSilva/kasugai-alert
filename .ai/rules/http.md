---
paths:
  - 'app/Http/**'
---

# Http

## Shared HTTP entry points for Web and API
Validate and authorize input in custom Form Requests, never in Controllers. The Web and API routes of a pair reuse the same Form Request, so keep Form Requests free of redirects and response formatting.

Every Web controller in app/Http/Controllers/Web has an API counterpart in app/Http/Controllers/Api/V1. Web controllers return views or redirects; API controllers return only JSON, using Eloquent API Resources where applicable. Both delegate to the same Services and differ only in the response they produce.
