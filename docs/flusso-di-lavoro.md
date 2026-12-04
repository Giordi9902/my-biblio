# Flusso di lavoro

- **GitHub flow**: `main` è sempre funzionante; ogni modifica nasce su un branch
  (`feat/…`, `fix/…`, `test/…`, `ci/…`) e torna su `main` con una pull request.
- **Commit convenzionali**: `feat:`, `fix:`, `refactor:`, `test:`, `docs:`, `chore:`, con un
  ambito facoltativo (`feat(prestiti): …`).
- **Integrazione continua** (`.github/workflows/ci.yml`): sintassi, PHPStan e PHPUnit con un
  MySQL di servizio, su PHP 8.1 e 8.3.
- **Branch protetto**: su GitHub, *Settings → Branches → Add rule* per `main`:
  "Require a pull request before merging" e "Require status checks to pass" con i due job
  `PHP 8.1` e `PHP 8.3`. Così una modifica che rompe i test non arriva su `main`.
- **Release**: versionamento semantico con tag annotati (`v0.1.0`, `v0.5.0`, `v1.0.0`) e
  [`CHANGELOG.md`](../CHANGELOG.md).
