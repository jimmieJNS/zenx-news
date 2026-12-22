<?php
return [
    'pluginVersion' => 'v1.0.3',
    'pluginName' => 'zenX News Manager',
    'pluginDescription' => 'Publish store news articles with admin manager, news page, sidebox and homepage block. Encapsulated, no core edits.',
    'pluginAuthor' => 'zenX',
    'pluginId' => 0,
    'zcVersions' => ['v2.2.0', 'v2.2.1', 'v2.2.2'],
        'changelog' => 'v1.0.3 2026-12-21: admin layout cleanup — How It Works help, article status badges, sticky save bars and unsaved-changes warning; v1.0.2 2026-12-17: admin page now loads admin_html_head.php (doctype/head/body + application_bottom) so Bootstrap and zenX Admin skin CSS apply; previously the admin header rendered unstyled. v1.0.1 2026-12-17: installer migrates any legacy plugin registration, version history, admin page/profile access and stored set_function references, preserving configuration keys, tables, settings and all merchant data. v1.0.1 Initial release.',
    'github_repo' => '',
    'pluginGroups' => [],
    'removesOldVersions' => true,
];
