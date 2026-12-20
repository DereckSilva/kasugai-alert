---
paths:
  - 'routes/**'
---

# Routes

## Web and API routing and authentication
Define browser routes in routes/web.php and API routes in routes/api.php, registering the API route file in bootstrap/app.php when introduced. Version API routes with a v1 prefix. Protect browser routes using the web session guard and CSRF middleware; protect API endpoints with the configured API authentication middleware and appropriate authorization. Both entry points use the same application Services and repository contracts; never infer authentication from the URI prefix.
