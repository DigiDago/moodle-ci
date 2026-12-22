# Changelog

All notable changes to this repository are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

Plugins call the workflows with the major version tag (`@v1`), which always
points to the latest `1.x.y` release. A breaking change requires a new major
version (`v2`).

## [Unreleased]

### Added

- `plugin-ci.yml`: reusable workflow running `moodle-plugin-ci` (PHP lint,
  phpmd, phpcs, phpdoc, validate, savepoints, mustache, grunt, PHPUnit and
  Behat).
  - The Moodle versions are selected from the target branch
    (`MOODLE_503_DEV`, `MOODLE_50X_DEV`). Tests are skipped on branches
    without a supported version.
  - Moodle 5.3 tested with PHP 8.3 / PostgreSQL 17 and PHP 8.4 / MariaDB 11.
  - Static checks run once per Moodle version.
  - Single `Result` status to require in branch protection.
- `security.yml`: reusable workflow for security checks.
  - Semgrep with Moodle-specific rules (SQL injection, XSS, missing login or
    sesskey checks, dangerous functions, unescaped Mustache output, unsafe
    JavaScript) and the `p/php` and `p/javascript` community rules.
  - Audit of `composer.lock` and `package-lock.json`.
  - Audit of the plugin's workflows with zizmor.
  - Secrets detection with detect-secrets.
  - `strict` and `exclude` inputs.
  - `all-branches` and `branch-pattern` inputs, to scan `main`, `master` and
    every `MOODLE_*_STABLE` branch.
  - Single `Result` status to require in branch protection.
- `templates/ci.yml`: workflow to copy into each plugin. Runs on PRs to
  `MOODLE_*_DEV` branches and on direct pushes to them, with a weekly
  security scan of `main`, `master` and `MOODLE_*_STABLE`.
- `lint.yml`: actionlint and zizmor on this repository's workflows, and tests
  of the Semgrep rules (`tests/semgrep`, `scripts/test-semgrep-rules.sh`).
- Dependabot updates of the pinned actions, and CODEOWNERS.

[Unreleased]: https://github.com/MON-ORG/moodle-ci/commits/main
