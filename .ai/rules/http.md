---
paths:
  - 'app/Http/**'
---

# Http

## Shared HTTP entry points for Web and API
Use custom Form Requests for request validation and authorization, sharing them when input contracts match. Controllers delegate application operations to Services and produce HTTP responses. Organize Web and API controllers in app/Http/Controllers/Web and app/Http/Controllers/Api/V1 when their response formats differ; use shared Services and repositories. API responses use Eloquent API Resources where applicable.
