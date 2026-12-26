---
paths:
  - 'routes/**'
---

# Routes

## API deferred: not the current focus
The API is not configured yet and is not the current focus. Do not create routes/api.php, API Controllers or token authentication, and do not install a token package, until the user asks for the API. Until then, the route parity and API authentication rules below are suspended: implement only the Web side, but keep validation in Form Requests and logic in Services so the API can reuse them later.

## Every web route must have an API equivalent
Every route in routes/web.php must have an equivalent in routes/api.php, created, changed or removed in the same change. Keep the same HTTP verb, URI and parameters, under the /api/v1 prefix, and the same route name prefixed with api.v1. (web `users.store` → api `api.v1.users.store`). Register routes/api.php in bootstrap/app.php when it is introduced.

Each pair uses separate Controllers: the Web controller returns views or redirects, the API controller returns only JSON, never a view or redirect. Both share the same Form Request, Services, repository contracts and Models.

## Session authentication for Web, token authentication for API
Protect Web routes with the session-based `web` guard (`auth:web`) and CSRF middleware. Sessions will be stored in Redis (configuration pending); never couple code to the session driver.

Protect API routes with a token guard, sent as a Bearer token. The API is stateless: do not add session, cookie or CSRF middleware to the `api` group, and do not read or write the session in API Controllers or shared Services. The token package is not installed yet; do not add one without approval.

Both routes of a pair require the same authentication level and authorization, changing only the guard. Never infer authentication from the URI prefix.
