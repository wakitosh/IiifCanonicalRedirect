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
- No config UI (auto-on behavior). If you need a toggle later, add a global setting and guard the logic. Site-specific toggles are not supported because the IIIF routes are site-agnostic.
- Redirect preserves IIIF version segment (`/iiif/3/` etc.) when present.
- Does not alter image API or collection/sequence endpoints.

## Version
0.1.0 — initial implementation.

## 日本語

数値の IIIF マニフェスト URL（`/iiif/123/manifest` や `/iiif/3/123/manifest`）にアクセスが来た場合、**IiifServer** と **CleanUrl** モジュールが有効であれば、識別子ベース（CleanUrl）の正規 URL へ 301 リダイレクトします。

### できること
- 数値 ID を使った IIIF マニフェストへの GET リクエストを検出します。
- アイテムの CleanUrl の識別子を取得します。
- 識別子が存在し、かつ純粋な数値でない場合、正規（canonical）な IIIF マニフェスト URL を生成し、恒久的（301）のリダイレクトを返します。
- 次の場合はスキップします: 依存モジュールが無効、GET 以外、識別子なし、識別子が数値のみ、既に正規 URL である、またはアイテム未発見。

### インストール
1. このフォルダ `IiifCanonicalRedirect` を `modules/` に配置します。
2. Omeka S の管理画面でモジュールを有効化します（IiifServer と CleanUrl を先に有効化）。
3. 必要に応じてキャッシュをクリアしてください。

### 注意
- 設定 UI はありません（自動で有効）。トグルが必要な場合はグローバル設定で実装してください。IIIF のルートはサイト非依存のため、サイト別設定はサポートしません。
- IIIF のバージョン（`/iiif/3/` など）指定があれば、そのバージョンを保持したままリダイレクトします。
- Image API や Collection/Sequence のエンドポイントの挙動は変更しません。

### バージョン
0.1.0 — 初回実装。
