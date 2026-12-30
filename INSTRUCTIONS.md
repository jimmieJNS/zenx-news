# zenX News Manager — Instructions

**Compatibility:** Zen Cart 2.0.0–2.2.3 (v1.0.4, 2026-12-23). Zen Cart 2.0.0-2.2.3 compatibility: executeUpgrade signature compatible with 2.0.0/2.0.1 installer base.

Install: copy `ZenxNews` to `zc_plugins/`, then Plugin Manager > Install.
Use: Tools > zenX News. Add title, excerpt, content, optional image, dates, sort order, Enabled. Save.
Display: homepage block (Settings > Show on homepage), news page `index.php?main_page=zenx_news`, optional sidebox via Layout Boxes Controller.
Uninstall: Plugin Manager > Uninstall (tables retained). Purge SQL is in README.
Test on a test store first.


License: GPL-2.0-or-later. See LICENSE.

## v1.0.4 (2026-12-21)

admin layout cleanup — How It Works help, article status badges, sticky save bars and unsaved-changes warning. Layout only — no settings, data or behavior changes.


## v1.0.5 (2026-12-30)

- Direct-access guards: opening a plugin PHP file by its web address now shows "Illegal Access" instead of a server error.
