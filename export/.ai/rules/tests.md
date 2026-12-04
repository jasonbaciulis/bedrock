---
paths:
  - 'tests/**'
---

# Tests

## Pest test style
Write tests with `test()` and a sentence that states the behaviour, not `it()`. Give each dataset row a descriptive string key.

## Test helper functions
Build fixtures with typed top-level helper functions in the test file, not `$this` properties set in `beforeEach()`. Pest loads them as global functions, so give each one a name that is unique in the suite.
