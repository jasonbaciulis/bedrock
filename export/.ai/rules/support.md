---
paths:
  - "app/Support/**"
---

# Support Guidelines

- `app/Support` holds reads that are not database queries, for example a class that reads files and returns what it finds. A database read goes to a custom Eloquent Builder or `app/Scopes` (see the controllers rules).
- A Support class has no side effects. When a class must also write, it is an Action (see the actions rules).
- Name a Support class for what it returns, with no verb and no suffix: `MissingPartials`, not `FindMissingPartials`. A verb name is for Actions.
- A Support class is `final readonly`, has one public `__invoke()` that takes the inputs, and gets its services through the constructor. Create one with `php artisan make:class Support/<Folder>/<Name> --invokable --no-interaction`.
