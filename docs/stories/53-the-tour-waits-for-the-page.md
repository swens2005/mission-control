# 53. The tour waits for the page to come to rest

## Story

As a visitor watching the autopilot, I want it to wait until the page
has finished loading before its next step, so a tour never loses its
way on a slow connection.

## Why

The "full story" browser test failed three times in CI with "Lost my
way" (19 and 24 November, 9 December 2026) and passed on a rerun each
time. The last time it stopped a deploy. The first report named step
47 of 56.

The cause: steps 44 to 46 switch back to the studio, wait for the
"View as client" button and open the projects. That button is on the
client's page too, so the wait ended at once and the visit to the
projects left while the switch was still in flight. When the server
answered the visit first, it answered as the client, and the project
link never came. Tests run at speed 0, where no caption gives the
switch time. A visitor on a slow connection could hit the same thing.

## Acceptance criteria

- [x] Before a step looks for its target, visits a page or starts a
      new demo, the runner waits until no Inertia request is in flight.
- [x] The wait shares the step's own timeout: a request that never
      finishes does not hang the tour, and a missing target still
      ends in "Lost my way".
- [x] Captions and chapter titles do not wait, so "this takes a few
      seconds" still shows while the request runs.
- [x] Pause, Next, Restart and Exit work during the wait.
- [x] Unit tests: a target that is also on the old page is not
      accepted while a request is in flight; a request that never
      finishes.
- [x] The browser tours pass ten times in a row locally.
- [ ] Checked on the live site after the deploy: the full story runs
      to "THE END".

## Not in this story

- Requests that are not Inertia's (none of the tours' steps depend on
  one without its own wait).
