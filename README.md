# Helmref · Sailing Coconuts

Sailing Coconuts is a fictional WordPress training academy with editable pages
and locally stored inquiries. Helmref runs independently using its own source,
runtime configuration, database, artifacts, and release commands.

## Start locally

Use Linux x86-64, Python 3.12+, Git with SHA-256 repository support (verified
with Git 2.43), PHP 8.5.13 with mysqli, and the native libaio and libnuma libraries. Runtime archives for WordPress 7.2 and MySQL 8.4.13
are downloaded and verified on initial setup. MySQL uses private Unix sockets
and HTTP binds to IPv4 loopback.

Build an artifact from the checked-out commit, then set up and start either role.

```sh
./bin/helmref build HEAD --output .artifacts/current.zip
digest=$(sha256sum .artifacts/current.zip | cut -d ' ' -f1)
./bin/helmref setup staging --artifact .artifacts/current.zip --digest "$digest"
./bin/helmref start staging
./bin/helmref stop staging
```

For the production role, run the same setup, start and stop commands with
`production`. Staging uses http://127.0.0.1:8091/ and production uses
http://127.0.0.1:8092/. Setup accepts `--port` for a different local port. Repeat
setup with the original role and port. It preserves existing pages, navigation
and installed plugin code. Keep `.run/` private. Set `HELMREF_STATE_DIR` to a
short disposable path for an independent run.

Run `./bin/helmref credentials staging` or the equivalent production command
to view that role’s generated editor login locally. Edit the site in
**Pages**, use the public **Contact** form with fictional data, and read
recent submissions in **Tools → Training inquiries**. No outbound mail is sent.

[Release and recovery](docs/releases.md)

[Phase 7 verification and release identities](docs/verification.md)
