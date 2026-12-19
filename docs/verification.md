# Phase 7 local verification

The standalone application and local lifecycle passed on December 18, 2026
EST (December 19 UTC). Runtime source: `a8c0f89418238afb891e3ac888df1ce02645990a`.
The verification checkout came from the separate Helmref draft history.
GitHub publication and cross-repository closure require the approved origin.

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
