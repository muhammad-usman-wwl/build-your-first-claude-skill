---
name: api-endpoint-builder
description: How to add endpoints to the QuickNotes API. Use whenever you add or change an API endpoint in this project — it defines the file layout, the standard file header, the database rules, the checks to run after every change, and the changelog habit for this codebase.
---

# QuickNotes API — Endpoint Workflow

When adding or changing an endpoint in this project, follow these rules exactly:

1. **One file per endpoint.** Put the endpoint code in `endpoints/<name>.php`. `index.php` is only the router: it may require the endpoint file and call it, but endpoint logic never lives in `index.php`.
2. **Standard header.** Every PHP file you create or edit starts with this docblock (adjust the purpose line):

   ```php
   /**
    * QuickNotes API
    * Purpose: <one line describing what this file does>
    * Conventions: PDO prepared statements only; JSON in, JSON out.
    */
   ```

3. **Prepared statements only.** Every query uses a PDO prepared statement — never interpolate values into SQL strings.
4. **Verify before you finish.** After any code change, run `php -l` on every PHP file you created or changed, then run `bash tests/smoke.sh`. Fix any failure before replying.
5. **Changelog.** Append one line to `CHANGELOG.md` (create the file if it is missing) in the form `- YYYY-MM-DD: <what changed>`.
