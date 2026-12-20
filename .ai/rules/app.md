---
paths:
  - 'app/**'
---

# App

## Mandatory layered application architecture
Application operations must follow Form Request → Controller → Service → Repository contract → Repository implementation → Eloquent model. Keep business logic in Services and application database queries and persistence in Repositories. Services inject repository interfaces; Models define entity attributes, casts, table mapping and typed Eloquent relationships. Share Services, Repositories and Models across Web and API entry points.

## Dependency injection variable naming
Name injected dependencies using the full injected type's short name in lower camelCase, including the Interface suffix. For example, inject UserRepositoryInterface as $userRepositoryInterface and UserService as $userService; use the same name when accessing the promoted property.

## Mandatory base classes for Controllers, Services and Repositories
All application Controllers extend the existing abstract App\Http\Controllers\BaseController directly or through an intermediate Controller base. All concrete Services extend abstract App\Services\BaseService; all concrete Repositories extend abstract App\Repositories\BaseRepository and implement their corresponding repository interfaces. Put genuinely shared methods in the respective base class and entity-specific methods in concrete classes. Keep shared Eloquent persistence and query methods in BaseRepository; expose shared repository operations through a shared repository contract extended by entity-specific contracts when applicable. Introduce the base classes with the first implementation that needs them.
