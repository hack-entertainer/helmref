# Phase 7 local verification

The standalone application and local lifecycle passed on December 18, 2026
EST (December 19 UTC). Runtime source: `a8c0f89418238afb891e3ac888df1ce02645990a`.
The initial verification checkout came from the separate SHA-1 draft history.
The publication verification below records the remote-format releases.

## Revisions and artifacts

| Release | Source revision | SHA-256 |
| --- | --- | --- |
| A · 1.0.0 | `d4c5c3772679cf66025709ff141d22b3d850978d` | `e116fdec2e90814215f3167825c46935375552dfefeabeaf33f88721ec20b146` |
| B · 1.1.0 | `095911558fc3baa3ad49908a3f5d17d64b91175b` | `07e8051afbbe7c634c3bd952cdb00076ac39231db949db1e5e1a2cadaa959080` |

From a clean clone, `./bin/check` passed Python syntax, PHP lint and
`git diff --check`. The documented `./bin/helmref build` command produced
both artifacts twice. Both pairs matched byte-for-byte under `cmp`.
The packages contain the plugin and generated source/version metadata.

## Runtime and browser

Linux x86-64, Python 3.12.3, PHP 8.5.13 with mysqli, WordPress 7.2 and
MySQL 8.4.13. The two roles initialized using the downloaded, digest-pinned
archives. Native MySQL used a private Unix socket per role. Setup, start, stop,
status and repeat provisioning ran against disposable local state.

- Staging on loopback port 8091 and the production role on port 8092 both
  started on A. A read-only status request returned target, version, actual
  source revision and health.
- Chrome 159.0.8154.112 navigated all five pages and checked responsive
  rendering at widths 1280 and 390. The browser verified successful synthetic
  submission, rejection of an invalid email, a login requirement for the
  inquiries screen, an authenticated WordPress page edit and the authorized
  leads list. No uncaught browser exceptions were observed.
- Wrong-target, wrong-digest and stale-revision requests failed before the
  staging change. Staging then applied B and showed its new footer. Production
  applied the same ZIP and digests.
- The WordPress editor saved newer page content after B and a second
  synthetic inquiry was submitted. Repeat setup preserved that state and B.
  Explicit restore then returned the production role to A. The stored page
  value and complete inquiry rows matched before and after restore and after
  restart. Staging stayed on B with its original content and no leads.
  Production also started and served requests while staging was stopped.

## Findings and boundary

The first release attempt exposed PHP's cached plugin path. The release
command now restarts only the selected role's PHP HTTP process after switching
the code pointer and verifies the new running identity. The local port
preflight was adjusted for prompt restart after an earlier connection closed.

This run qualified the local WordPress reference roles. Hosted infrastructure,
public ingress, email delivery and Helm integration were outside its scope.

## Publication verification

The approved `hack-entertainer/helmref` origin advertised Git SHA-256 and an
unborn `main` branch. The SHA-1 draft remains at
`78b5102bdb89d562b0259450b5cf0a31775f3fe0`. Exporting and importing its seven
commits retained every file byte, mode, author and committer identity,
timestamp and message. Its converted tip is
`dd1fd41393ef597264fac125ff8c8d19d6163618c66c85459102d5ba3f54c6af`.
The follow-up runtime change recognizes the native commit ID length for
each supported Git object format.

| Release | Published-history source revision | Artifact SHA-256 |
| --- | --- | --- |
| A · 1.0.0 | `890cef46fbb49392a3e398a00aa036bf7a0f5f97a0604e47036f03ab4f86f3fb` | `b9c91687e40ff05263049a08ea1f6f1b213558c85c24e78be458355b8f04cd92` |
| B · 1.1.0 | `5afe392342e27c9338eb59f959637de40af0cff02b9958b1b717e7521d84392b` | `5ea2d628ea4e80c4a7ed4af90332a343bd9c470c81485ab9e08772b409ebf33b` |

On December 19, 2026 UTC a fresh SHA-256 clone at runtime revision
`93b6cb075359b0cdbb343d04adfbc6f3ddcc94469ff086f764f903386adecf22`
passed `./bin/check`. Two `./bin/helmref build` invocations per release
produced byte-identical ZIPs under `cmp`. The ZIP digests differ from the
original because the build manifest contains the source revision.

The standalone lifecycle passed again against newly created local role
databases. Chrome 159.0.8154.112 verified all five pages at 1280 and 390 px,
valid and invalid forms, the WordPress editor and authenticated lead readback.
Wrong-role, wrong-digest and stale-revision inputs failed. Staging and
production received the exact same B artifact, then the production role
restored A. The newer page and lead rows were identical after restore and
restart, and staging stayed on B. No uncaught browser exceptions were
observed. Both test instances were stopped after verification.
