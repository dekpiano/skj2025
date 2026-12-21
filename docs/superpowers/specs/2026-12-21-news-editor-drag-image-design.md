# Drag images into news content design

- Intent: Let admins insert inline news images by dragging files into the detailed-content editor instead of using the toolbar image button.
- Scope: Quill editor in the add/edit news modal. Handle dragged image files, upload through the existing `Admin/News/uploadImage` endpoint, and insert returned remote URL at the drop location. Keep the toolbar image button and existing remote/local fallback behavior unchanged.
- Goals: Prevent browser navigation when dropping files; show clear upload failure feedback; preserve normal text selection and editor behavior.
- Non-goals: Change remote storage configuration, add clipboard paste behavior, or alter upload limits.
- Approach: Add Quill drop handling that filters image files, uploads each through the existing endpoint, and inserts successful images in order at the drop index.
- Builder call: Support multiple dragged images in one drop; report an error for unsupported files or failed uploads.
