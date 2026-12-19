# Local integration readiness — Helmref

**Disposition:** GO for use as an independent local managed reference system.
**Audit date:** 2026-12-19 (local time).
**Inspected reference revision:** `04a980c5445e9a085367975116dc231a531346be4cfb5a9317dddeddb61c0115`.
**Related Helm work:** [Slice 1.5 instructions](https://github.com/hack-entertainer/helm/blob/master/llm/instructions/phase-1.5-local-helmref-integration.md)
and [Helm integration audit](https://github.com/hack-entertainer/helm/blob/master/llm/audits/phase-1.5-local-helmref-integration.md).

This read-only audit inspects the already published reference, not a new
implementation or runtime verification. Refer to
[verification](../../docs/verification.md) for actual Phase 7 test evidence
and release identities.

## Observed capabilities

- The standalone [README](../../README.md) and `bin/helmref` provide build,
  setup, start, stop and status for each role. The runtime is native Linux,
  not dependent on Helm or Docker; stack.json pins WordPress 7.2 and MySQL
  8.4.13 archives/digests and PHP 8.5.13. The documented prerequisites
  include Python 3.12+, Git support for the native SHA-256 object format,
  mysqli and native database runtime libraries.
- Default origins are IPv4 loopback port 8091 (staging) and 8092 (production
  role). `HELMREF_STATE_DIR` selects independent local state; roles retain
  separate data and private MySQL sockets. Setup preserves existing pages,
  navigation and installed plugin code. The caller must keep local state
  private and not overwrite a pre-existing operator lab.
- The reference plugin already serves a minimal read-only status response
  containing database readiness, target identity, actual release revision
  and version. Its implementation reads the installed package metadata
  and checks database readiness. The documented status command validates
  target identity and health. No additional plugin endpoint, credentials or
  platform code change is required for the first read-only Helm adapter.
- The [release runbook](../../docs/releases.md) describes existing explicit
  role-bound release and recovery commands. They are not authorized for
  invocation by Helm in Slice 1.5.

## Evidence and caveats

Phase 7 independently qualified the five-page site, editor, lead capture,
reproducible artifacts, isolated staging and production-role state and
code-only restore preserving newer data and leads after restart. Published
Git SHA-256 source/artifact identities supersede the earlier SHA-1 draft
identities. Use the published repository and verified revision rather than
temporary draft paths. The exact release identity may differ from the current
documentation-only HEAD when the code is built from an earlier release commit.

The latest local inspection found the proposed permanent sibling checkout
directory lacked its own Git root. Establish a genuine independent clone in
a verified location; avoid accidentally operating on the parent repository.
Neither local runtime availability nor the joint Helm lab was tested in this
audit. Confirm compatible tools, provision a dedicated lab state path, verify
actual running identity and exercise independent stop/start at integration.

## Boundary

The reference remains independently runnable and maintainable from its own
repository. Helm consumes existing read-only status; the development launcher
delegates lifecycle commands to Helmref. No changes to the application, new
endpoint, external hosting, real inquiries or release authority expansion are
needed for Slice 1.5. Helm-side orchestration and contracts belong in Helm.
