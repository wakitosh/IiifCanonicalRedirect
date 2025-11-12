# IiifCanonicalRedirect

Numeric IIIF manifest URLs like `/iiif/123/manifest` (and versioned `/iiif/3/123/manifest`) are 301-redirected to their identifier-based canonical CleanUrl equivalents when both **IiifServer** and **CleanUrl** modules are active.

## What it does
- Detects incoming GET requests for numeric item IIIF manifest endpoints.
- Looks up the item's CleanUrl identifier.
- If an identifier exists and is not purely numeric, builds the canonical IIIF manifest URL and sends a permanent 301 redirect.
- Skips when: modules inactive, non-GET, no identifier, identifier is numeric-only, already canonical, or item not found.

## Installation
1. Place this folder `IiifCanonicalRedirect` in `modules/`.
2. Activate the module in Omeka S admin (ensure IiifServer + CleanUrl already active).
3. Clear caches if needed.

## Notes
- No config UI (auto-on behavior). If you need a toggle later, add a site/global setting and guard the logic.
- Redirect preserves IIIF version segment (`/iiif/3/` etc.) when present.
- Does not alter image API or collection/sequence endpoints.

## Version
0.1.0 — initial implementation.
