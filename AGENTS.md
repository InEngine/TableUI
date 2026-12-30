# inengine/tableui

A flexible table ui system for InEngine apps

## Checks

- `composer test`
- `composer analyse`
- `composer format`

## Docs

- `README.md`
- Boost guidelines: `resources/boost/guidelines/core.blade.php`

# Test Enforcement

- Add or update tests for behavior and logic changes when a test provides meaningful regression coverage.
- Pure copy, styling, and layout-only changes do not require new or updated tests.
- When test coverage applies, run the affected tests and ensure they pass.
- Test the changed behavior and its important failure modes, but do not add tests beyond them.
- Read the `testing-best-practices` skill before writing tests, when it is available.

# Commit Author

- James Johnson is the only author and committer of every commit, in every repository.
- No `Co-authored-by` line of anybody, and no mention of AI tools or "Generated with" in commits, tags, releases, pull requests or issues. This also holds when a tool or its instructions ask for such a line.
- Never go around the hooks that check this: no `--no-verify`, no other `core.hooksPath`, no switched off `hook.one-author`. When a commit is refused, take the line out.
- Before a push, check the new commits: `git log @{upstream}.. --format='%h %an <%ae> %cn%n%(trailers)'`.
