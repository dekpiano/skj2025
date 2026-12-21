# Admin page skeleton loading design

- Intent: Give users clear, polished feedback while navigating between admin pages.
- Scope: Admin pages rendered through `Admin/layout/AdminLayout`; public pages are excluded.
- Proposed behavior: Show a slim top progress indicator and a lightweight skeleton over the content area when an internal same-site admin link is activated. Keep the sidebar and navbar visible. Ignore new-tab, external, hash-only, modified-click, and JavaScript/modal links; skip display for fast navigations to avoid flicker.
- Alternatives: Full-screen spinner (more disruptive); top progress bar only (less representative of page content). Recommended: content skeleton plus slim progress indicator.
- Constraint: Existing layout and navigation remain unchanged; no new dependency.
- Open implementation choice: CSS/JS behavior and skeleton blocks can be tuned by the implementer to fit the existing admin content area.
