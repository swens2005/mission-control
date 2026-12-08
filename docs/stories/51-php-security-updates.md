# 51. Security updates for the PHP packages

## Story

As the maintainer, I want the PHP packages on releases without known
security advisories, so the live app does not run code with published
holes.

## Why

`composer audit` reported 56 advisories in 11 packages of the lock
file: Laravel (18, two of them high), Symfony's HTTP, routing, mailer,
mime, serializer and YAML packages, and the passkey libraries that
Fortify brings in (WebAuthn, CBOR, PKI). All have fixed releases inside
the version ranges `composer.json` already allows.

## Acceptance criteria

- [x] `composer audit --locked` reports no advisories.
- [x] `composer.json` is unchanged: only the lock file moves.
- [x] Each package is on its newest release that is at least two weeks
      old (released on or before 24 November 2026), not simply the
      newest.
- [x] Three exceptions, each because no older release has the fix:
      `spomky-labs/pki-framework` 1.6.4 and `spomky-labs/cbor-php`
      3.4.3 (both 5 December) and `symfony/http-kernel` 8.1.13
      (27 November).
- [x] Inertia's devtools, new in inertia-laravel 3.8, are switched off
      in `config/inertia.php`, with a test: in a local environment they
      would save every page's props to disk.
- [x] `npm audit` reports no vulnerabilities (nothing to change).
- [x] All checks pass locally, the browser tours too.
- [x] CI and the deploy pass on main. The secret scan failed once on a
      network error at GitHub (it could not reach its own API); the
      rerun passed.
- [x] The live site is clicked through in a browser with a fresh demo
      studio: login, flight deck, the four modules of a project,
      Projects, Clients and Activity. No console errors.

## Not in this story

- The releases of late November and December: they come with the next
  update, once they are two weeks old.
- Dependabot for Composer (it watches GitHub Actions only). In the
  backlog.
