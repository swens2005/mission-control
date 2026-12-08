# Backlog

Ideas that are out of scope for the current phase. Each module gets 3 to 5
stories at most; anything extra lands here instead of in the build.

- Dependabot for Composer and npm (story 51, 2026-12-08): it watches GitHub Actions only, so the PHP advisories went unseen until a manual `composer audit`. Either add both ecosystems to `.github/dependabot.yml` (a cooldown of 14 days matches the two-week rule) or run `composer audit` in CI. Changes CI, so ask first.
- Run the app under `/mission-control` locally too. Two subfolder bugs so far only showed up on production: the CSP header override (ADR 0006) and route prefixes (ADR 0002). (The post-deploy browser smoke test is done, story 34.)
- Email invitations for client contacts (needs working mail on the host; story 04 shows a one-time password instead).
- Dark mode for both portals (the starter kit's appearance toggle is removed in story 03).
- A real, non-sandbox studio workspace for Meagan in production, and a way to create its admin without SSH.
- Launch Control: full page weight (CSS, JS, images and fonts), not just the HTML document. Needs many more outbound requests per run.
- Launch Control: re-run checks on a schedule (cron) and notify when something regresses after launch.
- Proofmark: replies on comments (a thread per pin). Phase 3 keeps one comment per pin, resolved or open.
- Proofmark: compare two rounds side by side, and carry open comments over to the next round.
- Proofmark: PDF and video uploads (images only for now, see story 15).
- Palette Lab: a P3 (wide gamut) preview next to the sRGB swatch, for colors that had to be adjusted.
- Palette Lab: compare the brand kit against the live site's CSS (would reuse SafeFetcher).
- Scope: mixed VAT rates on one proposal (9% and 21%), with VAT per rate group (ADR 0010 uses one rate per proposal).
- Accessibility: a listen-through of the five main flows with NVDA (story 36 checked what a screen reader receives, in the accessibility tree, but not how it sounds).

- **Flaky browser test (2026-11-19):** "the full story" tour stopped at
  step 47 of 56 in CI once and passed on a rerun with the same code.
  Look at that step's wait if it happens again.
- The "full story" autopilot tour failed once in CI with "Lost my way"
  (24 Nov 2026, the Vite+ 1.8.0 push) and passed on a rerun. If it
  happens again, find the step that races and make it wait.
