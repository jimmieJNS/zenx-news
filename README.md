# zenX News Manager

Encapsulated Zen Cart plugin to publish store news articles. Replaces template news-box modules with a clean generic manager.

## Features
- Admin: Tools > zenX News — create/edit/enable/disable/delete articles, image upload, start/end dates, sort order, excerpt, HTML content
- Settings: enabled, heading, homepage count, sidebox count, show on homepage
- Storefront: news listing + article page at `index.php?main_page=zenx_news`, homepage latest-news block, optional sidebox (enable in Layout Boxes Controller)
- Only enabled, in-date articles display. No dummy articles are created or migrated.
- zenX Admin theme aware (light/dark, accent colors), compact thumbnails and action buttons
- Own tables with DB_PREFIX support, no core edits, no other plugin required

## Install
1. Copy `JnsNews` into `zc_plugins/` so you have `zc_plugins/JnsNews/v1.0.0/`.
2. Admin > Modules > Plugin Manager > zenX News Manager > Install.
3. Admin > Tools > zenX News to add articles.
4. Optional: Tools > Layout Boxes Controller > enable `zenx_news_sidebox.php`.

## Upgrade

Copy the new `JnsNews` folder over `zc_plugins/JnsNews/`, then Plugin
Manager > Upgrade when prompted. Install/upgrade is idempotent: the
`<prefix>zenx_news_articles` and `<prefix>zenx_news_settings` tables
(`DB_PREFIX` honoured) and the settings keys `enabled`, `heading`,
`homepage_count`, `sidebox_count`, `show_homepage` are created only if
missing; existing articles/settings are preserved. No external service.

## Uninstall
Plugin Manager > Uninstall removes the admin page and sidebox layout entry. Article/settings tables are retained so content is not lost.
Complete purge (optional, after backup):
```sql
DROP TABLE IF EXISTS zenx_news_articles;
DROP TABLE IF EXISTS zenx_news_settings;
```
Add your DB_PREFIX to table names if your store uses one. Uploaded
article images live under `images/news/` - delete that folder too for a
complete purge, then delete `zc_plugins/JnsNews/`.

## License
GPL-2.0-or-later. See LICENSE.
