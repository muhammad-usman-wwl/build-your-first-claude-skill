# QuickNotes API — Build Your First Claude Skill (SKILL.md)

A tiny JSON API for notes, built with plain PHP and MySQL (PDO) — and the
demo project from the **Simplified Dev Code Camp** video
*"Build Your First Claude Skill (SKILL.md) — Step by Step"*.

In the video, the same task — *"add a `GET /stats` endpoint"* — is given to
an AI coding agent twice: once with no guidance, and once with a **skill**
(`SKILL.md`) in the project. The difference is the whole lesson.

## The skill

The skill lives at [`.codex/skills/api-endpoint-builder/SKILL.md`](.codex/skills/api-endpoint-builder/SKILL.md).
`SKILL.md` is Anthropic's open **Agent Skills** standard: the same folder
works in Claude Code (`.claude/skills/`), Codex (`.codex/skills/`) and
other compatible agents. It teaches the agent this codebase's rules:

1. One file per endpoint in `endpoints/` — `index.php` is only the router
2. A standard docblock header on every PHP file
3. PDO prepared statements only
4. Verify after every change: `php -l` + `bash tests/smoke.sh`
5. A dated `CHANGELOG.md` entry for every change

## Run it

```bash
mysql < schema.sql          # create the database and table
php -S 127.0.0.1:8014 index.php
```

Database credentials are in `config.php` (demo user `demo` / `demo1234`).

## Endpoints

- `GET /notes` — list all notes, newest first
- `POST /notes` — create a note: `{"title": "...", "body": "...", "tag": "work"}`
- `GET /stats` — total note count and note counts grouped by tag

## Test

```bash
bash tests/smoke.sh
```
