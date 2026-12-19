# Release and recovery

Build twice from the same committed source and compare with `cmp`.
`./bin/helmref build REVISION` prints the source identity, version and SHA-256.
The deterministic ZIP contains only plugin code and generated source metadata.
Keep the previous verified artifact in `.artifacts/`.

Run `./bin/helmref status staging` and copy the observed revision. Deploy the
chosen artifact to that exact role:

```sh
./bin/helmref release staging --target staging --expected OBSERVED_SHA \
  --artifact .artifacts/B.zip --digest B_SHA256
./bin/helmref status staging
```

Verify the site and the new application version. Promote the same B artifact
to the production role in a separate command with that role's observed revision
and `--target production`. Check each role independently.

For code-only recovery, select A from the role's retained releases and explicitly name the same role and
its observed B revision:

```sh
./bin/helmref restore production --target production --expected B_SOURCE_SHA \
  --artifact .artifacts/A.zip --digest A_SHA256
./bin/helmref status production
```

Both commands verify the digest and the exact committed package bytes, inspect
the running target and revision, switch only the plugin pointer, restart that
role’s PHP HTTP process, and verify health and identity afterward. The role's release journal records confirmed
results. A failed post-switch observation leaves the prior artifact available
for explicit inspection and recovery. Site content and inquiries stay in the
role's database.
