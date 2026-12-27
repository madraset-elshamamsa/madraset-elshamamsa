# Contributing to Madraset El Shamamsa

Thank you for contributing. Keep changes small, use a branch and pull request,
and do not push directly to `main`.

## Before You Start

This repository is public, but production access, credentials and the local
database seed are only available to the maintainers. Outside contributors can
work on code, frontend and documentation with the Docker setup. Never put
secrets, learner data or quiz answers in a commit, issue or pull request.

1. Read [AGENTS.md](AGENTS.md) for repository safety rules and approval
   requirements.
2. Use [Local Development Setup](docs/Platform/local-dev-setup.md) as the
   Docker Compose quick start.
3. Follow the [Secrets and Local Files](docs/Platform/secrets-and-local-files.md)
   policy: request credentials through Bitwarden and the ignored local database
   dump through approved private file storage. Never commit either, upload them
   to an issue, or add them to a pull request.
4. Read the detailed [Contributor Workflows](docs/Platform/contributor-workflows.md)
   for the area you will change.

## Pull Request Workflow

1. Create a branch from current `main` using a short, descriptive name.
2. Make the smallest scoped change that addresses the issue.
3. Run the checks listed for the changed area.
4. Open a pull request, complete the repository PR template, and state any
   deployment, SQL, R2, content, or secret impact.
5. Wait for review and merge only through the protected `main` branch.

## Safety Rules

- Never commit `.env`, `workers/assistant/.dev.vars`, database dumps, or PHP
  secret files.
- Treat SQL, R2 scripts, path rewrites, deployment workflows, and broad
  content/media changes as review-first work.
- Ask before touching `manhag/`, `others/`, or production services.
- Keep Ask Zico credentials server-side; browsers must not receive Worker or
  provider secrets.

## Need Help?

Open or comment on a GitHub Issue with the affected area, expected outcome,
and any relevant screenshots or logs with secrets removed.
