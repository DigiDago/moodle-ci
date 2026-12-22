#!/usr/bin/env bash
# Tests the Moodle Semgrep rules embedded in security.yml against the test
# cases in tests/semgrep.
#
# Usage (from the repository root):
#   python3 -m venv .venv && .venv/bin/pip install semgrep pyyaml
#   PATH=".venv/bin:$PATH" scripts/test-semgrep-rules.sh
#
# Annotate test cases with "ruleid: <rule>" (a finding is expected on the
# next line) or "ok: <rule>" (no finding is expected). Any finding without
# an annotation fails the test.
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
WORKDIR="$(mktemp -d)"
trap 'rm -rf "$WORKDIR"' EXIT

# Extract the rules from the "rules" step of the "code" job.
python3 - "$ROOT/.github/workflows/security.yml" "$WORKDIR/moodle.yaml" <<'PY'
import sys
import yaml

with open(sys.argv[1], encoding="utf-8") as handle:
    workflow = yaml.safe_load(handle)
steps = workflow["jobs"]["code"]["steps"]
rules = next(step for step in steps if step.get("id") == "rules")["env"]["MOODLE_RULES"]
yaml.safe_load(rules)  # Fails early on invalid YAML.
with open(sys.argv[2], "w", encoding="utf-8") as handle:
    handle.write(rules)
PY

cp "$ROOT"/tests/semgrep/* "$WORKDIR/"

# Semgrep pairs each test file with the rule file of the same base name
# (moodle.login.php -> moodle.login.yaml), so copy the rules for each one.
for file in "$WORKDIR"/moodle.*.php; do
  [ -e "$file" ] || continue
  name="$(basename "$file" .php)"
  cp "$WORKDIR/moodle.yaml" "$WORKDIR/$name.yaml"
done

SEMGREP_ENABLE_VERSION_CHECK=0 semgrep --metrics=off --test "$WORKDIR"
