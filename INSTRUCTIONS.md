# zenX News Manager — Instructions

## Install
1. Copy `JnsNews` into `zc_plugins/` so you have `zc_plugins/JnsNews/v1.0.0/`.
2. Admin > Modules > Plugin Manager > zenX News Manager > Install. This
   creates the `<prefix>zenx_news_articles` and
   `<prefix>zenx_news_settings` tables (`DB_PREFIX` honoured), seeds the
   settings (`enabled`, `heading`, `homepage_count`, `sidebox_count`,
   `show_homepage`), registers Tools > zenX News, and adds the
   `zenx_news_sidebox.php` layout entry (off by default).
3. Tools > zenX News to add articles. Optional: Tools > Layout Boxes
   Controller > enable `zenx_news_sidebox.php`.

## Use
Tools > zenX News. Add title, excerpt, content, optional image (uploaded
to `images/news/`), dates, sort order, Enabled. Save.
Display: homepage block (Settings > Show on homepage), news page
`index.php?main_page=zenx_news`, optional sidebox via Layout Boxes
Controller. Only enabled, in-date articles display.

## Upgrade
Copy the new folder over `zc_plugins/JnsNews/`, then Plugin Manager >
Upgrade when prompted. Tables/settings are created only if missing;
existing articles are preserved. No external service is contacted.

## Uninstall / purge
Plugin Manager > Uninstall removes the admin page and the sidebox layout
entry; article/settings tables are **retained** so content is not lost.
Complete purge (optional, irreversible, after backup), adding your
`DB_PREFIX` if your store uses one:

```sql
DROP TABLE IF EXISTS zenx_news_articles;
DROP TABLE IF EXISTS zenx_news_settings;
```

Then delete `images/news/` (uploaded article images) and
`zc_plugins/JnsNews/`. Test on a test store first.
