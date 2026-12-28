# Security Policy

Madraset El Shamamsa is a live website used by children, families and church
servants. Please report security problems privately so they can be fixed
before anyone can misuse them.

## Reporting a vulnerability

- Use GitHub's **[Report a vulnerability](https://github.com/madraset-elshamamsa/madraset-elshamamsa/security/advisories/new)**
  form (Security tab of this repository), or
- email **contactus@madraset-elshamamsa.com** with the subject "Security".

Please do **not** open a public issue, pull request or discussion for a
security problem.

Include what you found, the affected page or endpoint, and the steps to
reproduce it. You can expect a first reply within 7 days. This is a volunteer
project, so there is no bug bounty, but reporters are credited in the fix if
they wish.

## Scope

In scope: the code in this repository and the site it runs,
`madraset-elshamamsa.com` and `assets.madraset-elshamamsa.com`.

Out of scope: third-party services (Cloudflare, Algolia, OneSignal, Resend,
hosting provider), denial-of-service testing, social engineering, and automated
scanning that sends large volumes of requests to the live site.

## Please don't

- access, change or delete data that isn't yours, in particular any learner's
  account, answers or personal details
- run tests against the production database; use the local Docker setup
  described in [Local Development Setup](docs/Platform/local-dev-setup.md)
