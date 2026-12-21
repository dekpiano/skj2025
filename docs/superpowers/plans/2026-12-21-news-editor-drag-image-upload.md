# News editor drag image upload Implementation Plan

> **For agentic workers:** Use superpowers:executing-plans to implement this plan task-by-task.

**Goal:** Dragged images in the detailed news editor upload to the existing image server instead of embedding Base64 in the news HTML.

**Architecture:** Handle Quill's native `drop` and image `paste` file events, prevent default Base64 insertion, send files through existing `/Admin/News/uploadImage`, then insert returned URLs at the target index. Preserve existing toolbar upload and server fallback behavior.

**Tech Stack:** Quill, browser JavaScript, existing CodeIgniter 4 upload endpoint.

**Spec:** `docs/superpowers/specs/2026-12-21-news-editor-drag-image-design.md`

## Global Constraints

- Do not change image server configuration or upload endpoint behavior.
- Do not alter existing toolbar image uploads.
- Support multiple dropped image files in order; reject unsupported files with visible feedback.

## Review Focus

- Drop text and non-image files should retain expected browser/editor behavior.
- Dropped images should not become `data:` URLs in editor HTML.
- Multiple images should retain order and upload failures should be visible.

### Task 1: Route dropped image files through existing uploader

**Files:** Modify `app/Views/Admin/PageAdminNews/PageAdminNewsMain.php`.

- [ ] Extract shared image upload helper used by toolbar and drop/paste handlers.
- [ ] Add drop and image-file paste handlers to detailed-content Quill editor; prevent native data-URL embed.
- [ ] Insert remote URLs in original file order at drop/caret index and report errors.
- [ ] Review diff and run available whitespace/syntax checks.
