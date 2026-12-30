# zenX News Manager

**Compatibility:** Zen Cart 2.0.0–2.2.3 (v1.0.4, 2026-12-23). Zen Cart 2.0.0-2.2.3 compatibility: executeUpgrade signature compatible with 2.0.0/2.0.1 installer base.

Encapsulated Zen Cart plugin to publish store news articles. Replaces template news-box modules with a clean generic manager.

## Features
- Admin: Tools > zenX News — create/edit/enable/disable/delete articles, image upload, start/end dates, sort order, excerpt, HTML content
- Settings: enabled, heading, homepage count, sidebox count, show on homepage
- Storefront: news listing + article page at `index.php?main_page=zenx_news`, homepage latest-news block, optional sidebox (enable in Layout Boxes Controller)
- Only enabled, in-date articles display. No dummy articles are created or migrated.
- zenX Admin theme aware (light/dark, accent colors), compact thumbnails and action buttons
- Own tables with DB_PREFIX support, no core edits, no other plugin required

## Install
1. Copy `ZenxNews` into `zc_plugins/` so you have `zc_plugins/ZenxNews/v1.0.5/`.
2. Admin > Modules > Plugin Manager > zenX News Manager > Install.
3. Admin > Tools > zenX News to add articles.
4. Optional: Tools > Layout Boxes Controller > enable `zenx_news_sidebox.php`.

## Uninstall
Plugin Manager > Uninstall removes the admin page and sidebox layout entry. Article/settings tables are retained so content is not lost.
Complete purge (optional, after backup):
```sql
DROP TABLE IF EXISTS zenx_news_articles;
DROP TABLE IF EXISTS zenx_news_settings;
```
Add your DB_PREFIX to table names if your store uses one.

## License
GPL-2.0-or-later. See LICENSE.

## v1.0.4 (2026-12-21)

admin layout cleanup — How It Works help, article status badges, sticky save bars and unsaved-changes warning. Layout only — no settings, data or behavior changes.


## v1.0.5 (2026-12-30)

- Direct-access guards: opening a plugin PHP file by its web address now shows "Illegal Access" instead of a server error.
