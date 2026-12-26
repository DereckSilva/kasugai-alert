---
paths:
  - 'tests/**'
---

# Tests

## Mocks for injected dependencies, in-memory SQLite for queries
Follow the testing-best-practices skill and Laravel's own testing tools (framework fakes, Pest\Laravel\mock, factories); add nothing custom when Laravel already provides it.

Mock injected dependencies: when testing a class, mock the contracts injected into it through the container (e.g. a Service test mocks its RepositoryInterface with `use function Pest\Laravel\mock;`), so each test covers only the class under test. Always mock anything that leaves the process, such as Redis or external APIs.

Do not mock queries: test Repository queries and persistence (inserts, creates, updates) against real queries on the in-memory SQLite database from phpunit.xml (DB_CONNECTION=sqlite, DB_DATABASE=:memory:), with factories for the records. Never point tests at a real development or production database. Reset the database between tests with Laravel's LazilyRefreshDatabase trait, enabled in tests/Pest.php.
