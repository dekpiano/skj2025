# Admin page skeleton loading Implementation Plan

> **For agentic workers:** Use superpowers:executing-plans to implement this plan task-by-task.

**Goal:** Show polished loading feedback for internal admin page navigation.

**Architecture:** Add one hidden skeleton region and top progress indicator to the shared AdminLayout, then style and activate it from the AdminFooter navigation script. Only ordinary same-origin admin navigations trigger it.

**Tech Stack:** CodeIgniter 4 PHP views, CSS, vanilla JavaScript.

**Spec:** `docs/superpowers/specs/2026-12-21-admin-page-skeleton-loading-design.md`

## Global Constraints

- Public pages are excluded.
- Keep the admin sidebar and navbar visible.
- No new dependency.
- Ignore new-tab, external, hash-only, modified-click, and JavaScript/modal links.
- Avoid flicker on fast navigations.

## Review Focus

- Modified clicks and external links must not show loading.
- Hash links and JavaScript/modal controls must not show loading.
- Fast navigations should not flash the skeleton.
- Keyboard-activated ordinary anchors should work like pointer clicks.

### Task 1: Add shared navigation skeleton

**Files:** Modify `app/Views/Admin/layout/AdminLayout.php`, `app/Views/Admin/layout/AdminFooter.php`.

- [ ] Add accessible hidden skeleton markup inside `.content-wrapper` after the rendered content.
- [ ] Add responsive shimmer styling, top progress indicator, and reduced-motion handling.
- [ ] Add delegated click handler for eligible same-origin admin links; reveal after a short delay and cancel if navigation is aborted or page is restored from bfcache.
- [ ] Review diff and run PHP syntax checks on changed PHP files.
