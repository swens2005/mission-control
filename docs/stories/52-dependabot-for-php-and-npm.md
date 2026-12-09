# 52. Dependabot watches the PHP and npm packages

## Story

As the maintainer, I want Dependabot to propose updates for the PHP
and npm packages, so a security fix is not missed until someone runs
an audit by hand.

## Why

Dependabot watched GitHub Actions only. The 56 advisories of story 51
were found by a manual `composer audit`. Meagan said yes to this on
8 December 2026.

## Acceptance criteria

- [x] `.github/dependabot.yml` has a weekly entry for Composer and one
      for npm, each grouped into one pull request.
- [x] A release is proposed only when it is two weeks old (a cooldown
      of 14 days), which matches the rule for new packages.
- [x] Major versions are left out: they are moved by hand, in a story.
- [x] Vite+ and its two partners (`vite`, `vitest`) are left out: the
      three entries move together, by hand.
- [x] Nothing else in CI changes, and no GitHub setting is touched.
- [x] Dependabot's first pull request for each shows CI passing (npm,
      #4, merged on 9 December 2026; nothing was due for Composer).

## Not in this story

- Merging by itself. Every pull request is still read and merged by
  hand, after its checks pass.
- Dependabot's security alerts: that is a GitHub setting, and
  Meagan's to switch on.
