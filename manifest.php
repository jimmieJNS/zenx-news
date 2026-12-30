<?php
return [
    'pluginVersion' => 'v1.0.5',
    'pluginName' => 'zenX News Manager',
    'pluginDescription' => 'Publish store news articles with admin manager, news page, sidebox and homepage block. Encapsulated, no core edits.',
    'pluginAuthor' => 'zenX',
    'pluginId' => 0,
    'zcVersions' => ['v200', 'v201', 'v210', 'v221', 'v222', 'v223'],
        'changelog' => 'v1.0.5 2026-12-30: direct-access guards on plugin PHP files (typing a plugin file URL now shows Illegal Access instead of a server error). v1.0.4 2026-12-23: Zen Cart 2.0.0-2.2.3 compatibility: executeUpgrade signature compatible with 2.0.0/2.0.1 installer base; v1.0.3 2026-12-21: admin layout cleanup — How It Works help, article status badges, sticky save bars and unsaved-changes warning; v1.0.2 2026-12-17: admin page now loads admin_html_head.php (doctype/head/body + application_bottom) so Bootstrap and zenX Admin skin CSS apply; previously the admin header rendered unstyled. v1.0.1 2026-12-17: installer migrates any legacy plugin registration, version history, admin page/profile access and stored set_function references, preserving configuration keys, tables, settings and all merchant data. v1.0.1 Initial release.',
    'github_repo' => '',
    'pluginGroups' => [],
    'removesOldVersions' => true,
];
