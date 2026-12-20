---
paths:
  - 'app/Providers/**'
---

# Providers

## Register repository bindings in AppServiceProvider
Register repository interface-to-implementation bindings in AppServiceProvider::register() using the Laravel container. Keep contracts in app/Repositories/Contracts and implementations in app/Repositories; Services depend on the contracts through constructor injection.
