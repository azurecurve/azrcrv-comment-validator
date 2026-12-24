# [Comment Validator](https://development.azurecurve.co.uk/classicpress-plugins/comment-validator/)
![Plugin Banner](/assets/images/banner-1544x500.png)

Validates comments using a multi-layer scoring engine.

## Description

Comment Validator protects your site from spam by replacing simple pass/fail checks with a cumulative scoring engine. Each comment is assessed across multiple layers — honeypot detection, secure time tokens, JavaScript verification, user interaction tracking, rate limiting, IP reputation, and content analysis including link density, spam keywords, all-caps ratio, repeated characters, duplicate detection, and disposable email domains.

Each check contributes a configurable weight to a total score. When the score reaches the moderation threshold the comment is held for review; when it reaches the spam threshold it is marked as spam and the submitting IP has its reputation score incremented, making future submissions from that address increasingly likely to be caught. IP reputation scores decay daily so legitimate users are not permanently penalised.

All weights and thresholds are adjustable from the settings page without touching code. The spam score and triggered rules for each comment are displayed directly in the comments list, making moderation triage quick and transparent.

This plugin is multisite compatible; each site can be set to use network settings or locally defined ones.

## Installation

* Download the latest release of the plugin from [GitHub](https://github.com/azurecurve/azrcrv-comment-validator/releases/latest/).
* Upload the entire zip file using the Plugins upload function in your ClassicPress admin panel.
* Activate the plugin.
* Configure relevant settings via the configuration page in the admin control panel (azurecurve menu).

## Frequently Asked Questions

### Can I translate this plugin?

Yes, the .pot file is in the plugins languages folder/; if you do translate this plugin, please sent the .po and .mo files to translations@azurecurve.co.uk for inclusion in the next version (full credit will be given).

### Is this plugin compatible with both WordPress and ClassicPress?

This plugin is developed for ClassicPress, but will likely work on WordPress.

## Changelog

### [Version 3.1.2](https://github.com/azurecurve/azrcrv-comment-validator/releases/tag/v3.1.2)

* Update UpdateClient.class.php to 2.6.0.

### [Version 3.1.1](https://github.com/azurecurve/azrcrv-comment-validator/releases/tag/v3.1.1)

* Update readme.md and remove readme.txt (not required for ClassicPress).
* Update azurecurve menu.
* Remove last traces of jQuery to avoid deprecation notices.

### [Version 3.1.0](https://github.com/azurecurve/azrcrv-comment-validator/releases/tag/v3.1.0)

* Add auto-delete feature for high spam scores.
* Add direct access check to php files.
* Fix plugin icon and banners.
* Fix broken heading markup on Protect Usernames settings section.

### [Version 3.0.4](https://github.com/azurecurve/azrcrv-comment-validator/releases/tag/v3.0.4)

* Fix headings on settings tabs.

### [Version 3.0.3](https://github.com/azurecurve/azrcrv-comment-validator/releases/tag/v3.0.3)

* Upgrade UpdateClient.
* Update azurecurve plugins list.
* Replace jquery with vanilla js.
* Remove multisite functionality (plugin will still work on multisite, but no specific functionality is present).

### [Version 3.0.2](https://github.com/azurecurve/azrcrv-comment-validator/releases/tag/v3.0.2)

* Update settings tabs and css to format th elements correctly.

### [Version 3.0.1](https://github.com/azurecurve/azrcrv-comment-validator/releases/tag/v3.0.1)

* Update description and list of plugins.

### [Version 3.0.0](https://github.com/azurecurve/azrcrv-comment-validator/releases/tag/v3.0.0)

* Complete rewrite of comment validation engine.
* Replaced binary pass/fail checks with a cumulative scoring system.
* Added configurable scoring weights and thresholds via the settings page.
* Added rate limiting with configurable submissions per minute.
* Added secure server-side time token (replaces plain timestamp).
* Added JavaScript execution verification.
* Added user interaction time tracking.
* Added user agent check.
* Added all-caps ratio detection.
* Added repeated character sequence detection.
* Added duplicate comment detection via content hashing.
* Added disposable/spam email domain checking.
* Added expanded spam keyword detection.
* Added persistent IP reputation tracking via dedicated database table.
* Added daily IP reputation decay via scheduled cron job.
* Added spam score display in comment row actions on the comments list screen.
* Added nonce verification on all comment form submissions.
* Added sanitisation of all admin settings inputs.
* Fixed admin settings page CSRF vulnerability.
* Fixed time token being consumed on failed submissions, causing missing_token errors on back navigation.
* Removed plain timestamp field in favour of secure server-side token.
* Updated honeypot field to use inline CSS hiding to prevent CSS-based detection.
* Added database table cleanup and cron unscheduling on plugin uninstall.

### [Version 2.1.1](https://github.com/azurecurve/azrcrv-comment-validator/releases/tag/v2.1.1)

* Update plugin header for compatibility with ClasssicPress v2.

### [Version 2.1.0](https://github.com/azurecurve/azrcrv-comment-validator/releases/tag/v2.1.0)

* Fix bug with error handling.
* Add option for honeypot on comment form.
* Add option to validate time delay from page load before comment can be submitted.
* Update Update Manager to version 2.5.0.
* Update plugin header and readme for compatibility with ClassicPress Directory v2.

### [Version 2.0.2](https://github.com/azurecurve/azrcrv-comment-validator/releases/tag/v2.0.2)

* Update readme file for compatibility with ClassicPress Directory.

### [Version 2.0.1](https://github.com/azurecurve/azrcrv-comment-validator/releases/tag/v2.0.1)

* Fix Update Manager View Details link (contributed by xxsimoxx).

### [Version 2.0.0](https://github.com/azurecurve/azrcrv-comment-validator/releases/tag/v2.0.0)

* Refactor code to use namespace, improve security and improve maintainability.
* Update language file.
* Update Update Manager to version 2.4.3.

### [Version 1.3.2](https://github.com/azurecurve/azrcrv-comment-validator/releases/tag/v1.3.2)

* Update readme files.
* Update language template.
* Fix bug with azurecurve menu.

### [Version 1.3.1](https://github.com/azurecurve/azrcrv-comment-validator/releases/tag/v1.3.1)

* Update azurecurve menu.
* Update readme files.

### [Version 1.3.0](https://github.com/azurecurve/azrcrv-comment-validator/releases/tag/v1.3.0)

* Update translations to escape strings.
* Update azurecurve menu and logo.

### [Version 1.2.1](https://github.com/azurecurve/azrcrv-comment-validator/releases/tag/v1.2.1)

* Fix problem with load of plugin icon and banner.

### [Version 1.2.0](https://github.com/azurecurve/azrcrv-comment-validator/releases/tag/v1.2.0)

* Fix plugin action link to use admin_url() function.
* Rewrite option handling so defaults not stored in database on plugin initialisation.
* Add plugin icon and banner.
* Update azurecurve plugin menu.

### [Version 1.1.4](https://github.com/azurecurve/azrcrv-comment-validator/releases/tag/v1.1.4)

* Fix bug with setting of default options.
* Fix bug with plugin menu.
* Update plugin menu css.

### [Version 1.1.3](https://github.com/azurecurve/azrcrv-comment-validator/releases/tag/v1.1.3)

* Rewrite default option creation function to resolve several bugs.
* Upgrade azurecurve plugin to store available plugins in options.

### [Version 1.1.2](https://github.com/azurecurve/azrcrv-comment-validator/releases/tag/v1.1.2)

* Update Update Manager class to v2.0.0.
* Update action link.
* Update azurecurve menu icon with compressed image.

### [Version 1.1.1](https://github.com/azurecurve/azrcrv-comment-validator/releases/tag/v1.1.1)

* Fix bug with incorrect language load text domain.

### [Version 1.1.0](https://github.com/azurecurve/azrcrv-comment-validator/releases/tag/v1.1.0)

* Add integration with Update Manager for automatic updates.
* Fix issue with display of azurecurve menu.
* Change settings page heading.
* Add load_plugin_textdomain to handle translations.

### [Version 1.0.1](https://github.com/azurecurve/azrcrv-comment-validator/releases/tag/v1.0.1)

* Update azurecurve menu for easier maintenance.
* Move require of azurecurve menu below security check.

### [Version 1.0.0](https://github.com/azurecurve/azrcrv-comment-validator/releases/tag/v1.0.0)

* Initial release for ClassicPress forked from azurecurve Comment Validator WordPress Plugin.
* Add option to prevent unregistered user using registered username.

## Other Notes

### About azurecurve

**azurecurve** was one of the first plugin developers to start developing for ClassicPress; all plugins are available from [azurecurve Development](https://development.azurecurve.co.uk/) and are integrated with the [Update Manager plugin](https://directory.classicpress.net/plugins/update-manager) for fully integrated, no hassle, updates.

The plugins available from **azurecurve** are:

* Add Open Graph Tags - [details](https://development.azurecurve.co.uk/classicpress-plugins/add-open-graph-tags/) / [download](https://github.com/azurecurve/azrcrv-add-open-graph-tags/releases/latest/)
* Add Twitter Cards - [details](https://development.azurecurve.co.uk/classicpress-plugins/add-twitter-cards/) / [download](https://github.com/azurecurve/azrcrv-add-twitter-cards/releases/latest/)
* Avatars - [details](https://development.azurecurve.co.uk/classicpress-plugins/avatars/) / [download](https://github.com/azurecurve/azrcrv-avatars/releases/latest/)
* BBCode - [details](https://development.azurecurve.co.uk/classicpress-plugins/bbcode/) / [download](https://github.com/azurecurve/azrcrv-bbcode/releases/latest/)
* Breadcrumbs - [details](https://development.azurecurve.co.uk/classicpress-plugins/breadcrumbs/) / [download](https://github.com/azurecurve/azrcrv-breadcrumbs/releases/latest/)
* Broken Links - [details](https://development.azurecurve.co.uk/classicpress-plugins/broken-links/) / [download](https://github.com/azurecurve/azrcrv-broken-links/releases/latest/)
* Call-out Boxes - [details](https://development.azurecurve.co.uk/classicpress-plugins/call-out-boxes/) / [download](https://github.com/azurecurve/azrcrv-call-out-boxes/releases/latest/)
* Chroma - [details](https://development.azurecurve.co.uk/classicpress-plugins/chroma/) / [download](https://github.com/azurecurve/azrcrv-chroma/releases/latest/)
* Code - [details](https://development.azurecurve.co.uk/classicpress-plugins/code/) / [download](https://github.com/azurecurve/azrcrv-code/releases/latest/)
* Comment Validator - [details](https://development.azurecurve.co.uk/classicpress-plugins/comment-validator/) / [download](https://github.com/azurecurve/azrcrv-comment-validator/releases/latest/)
* Conditional Links - [details](https://development.azurecurve.co.uk/classicpress-plugins/conditional-links/) / [download](https://github.com/azurecurve/azrcrv-conditional-links/releases/latest/)
* Contact Forms - [details](https://development.azurecurve.co.uk/classicpress-plugins/contact-forms/) / [download](https://github.com/azurecurve/azrcrv-contact-forms/releases/latest/)
* Disable FLoC - [details](https://development.azurecurve.co.uk/classicpress-plugins/disable-floc/) / [download](https://github.com/azurecurve/azrcrv-disable-floc/releases/latest/)
* Display After Post Content - [details](https://development.azurecurve.co.uk/classicpress-plugins/display-after-post-content/) / [download](https://github.com/azurecurve/azrcrv-display-after-post-content/releases/latest/)
* Estimated Read Time - [details](https://development.azurecurve.co.uk/classicpress-plugins/estimated-read-time/) / [download](https://github.com/azurecurve/azrcrv-estimated-read-time/releases/latest/)
* Events - [details](https://development.azurecurve.co.uk/classicpress-plugins/events/) / [download](https://github.com/azurecurve/azrcrv-events/releases/latest/)
* Feed to Post - [details](https://development.azurecurve.co.uk/classicpress-plugins/feed-to-post/) / [download](https://github.com/azurecurve/azrcrv-feed-to-post/releases/latest/)
* Filtered Categories - [details](https://development.azurecurve.co.uk/classicpress-plugins/filtered-categories/) / [download](https://github.com/azurecurve/azrcrv-filtered-categories/releases/latest/)
* Flags - [details](https://development.azurecurve.co.uk/classicpress-plugins/flags/) / [download](https://github.com/azurecurve/azrcrv-flags/releases/latest/)
* Floating Featured Image - [details](https://development.azurecurve.co.uk/classicpress-plugins/floating-featured-image/) / [download](https://github.com/azurecurve/azrcrv-floating-featured-image/releases/latest/)
* Get GitHub File - [details](https://development.azurecurve.co.uk/classicpress-plugins/get-github-file/) / [download](https://github.com/azurecurve/azrcrv-get-github-file/releases/latest/)
* Icons - [details](https://development.azurecurve.co.uk/classicpress-plugins/icons/) / [download](https://github.com/azurecurve/azrcrv-icons/releases/latest/)
* Image Optimiser - [details](https://development.azurecurve.co.uk/classicpress-plugins/image-optimiser/) / [download](https://github.com/azurecurve/azrcrv-image-optimiser/releases/latest/)
* Images - [details](https://development.azurecurve.co.uk/classicpress-plugins/images/) / [download](https://github.com/azurecurve/azrcrv-images/releases/latest/)
* Insult Generator - [details](https://development.azurecurve.co.uk/classicpress-plugins/insult-generator/) / [download](https://github.com/azurecurve/azrcrv-insult-generator/releases/latest/)
* Load Admin CSS - [details](https://development.azurecurve.co.uk/classicpress-plugins/load-admin-css/) / [download](https://github.com/azurecurve/azrcrv-load-admin-css/releases/latest/)
* Loop Injection - [details](https://development.azurecurve.co.uk/classicpress-plugins/loop-injection/) / [download](https://github.com/azurecurve/azrcrv-loop-injection/releases/latest/)
* Lorem Ipsum Generator - [details](https://development.azurecurve.co.uk/classicpress-plugins/lorem-ipsum-generator/) / [download](https://github.com/azurecurve/azrcrv-lorem-ipsum-generator/releases/latest/)
* Maintenance Mode - [details](https://development.azurecurve.co.uk/classicpress-plugins/maintenance-mode/) / [download](https://github.com/azurecurve/azrcrv-maintenance-mode/releases/latest/)
* Markdown - [details](https://development.azurecurve.co.uk/classicpress-plugins/markdown/) / [download](https://github.com/azurecurve/azrcrv-markdown/releases/latest/)
* Nearby - [details](https://development.azurecurve.co.uk/classicpress-plugins/nearby/) / [download](https://github.com/azurecurve/azrcrv-nearby/releases/latest/)
* Page Index - [details](https://development.azurecurve.co.uk/classicpress-plugins/page-index/) / [download](https://github.com/azurecurve/azrcrv-page-index/releases/latest/)
* Post Archive - [details](https://development.azurecurve.co.uk/classicpress-plugins/post-archive/) / [download](https://github.com/azurecurve/azrcrv-post-archive/releases/latest/)
* Quiz Engine - [details](https://development.azurecurve.co.uk/classicpress-plugins/quiz-engine/) / [download](https://github.com/azurecurve/azrcrv-quiz-engine/releases/latest/)
* Read GitHub File - [details](https://development.azurecurve.co.uk/classicpress-plugins/read-github-file/) / [download](https://github.com/azurecurve/azrcrv-read-github-file/releases/latest/)
* Redirect - [details](https://development.azurecurve.co.uk/classicpress-plugins/redirect/) / [download](https://github.com/azurecurve/azrcrv-redirect/releases/latest/)
* Remove Revisions - [details](https://development.azurecurve.co.uk/classicpress-plugins/remove-revisions/) / [download](https://github.com/azurecurve/azrcrv-remove-revisions/releases/latest/)
* RSS Feed - [details](https://development.azurecurve.co.uk/classicpress-plugins/rss-feed/) / [download](https://github.com/azurecurve/azrcrv-rss-feed/releases/latest/)
* RSS Suffix - [details](https://development.azurecurve.co.uk/classicpress-plugins/rss-suffix/) / [download](https://github.com/azurecurve/azrcrv-rss-suffix/releases/latest/)
* Series Index - [details](https://development.azurecurve.co.uk/classicpress-plugins/series-index/) / [download](https://github.com/azurecurve/azrcrv-series-index/releases/latest/)
* Shortcodes in Comments - [details](https://development.azurecurve.co.uk/classicpress-plugins/shortcodes-in-comments/) / [download](https://github.com/azurecurve/azrcrv-shortcodes-in-comments/releases/latest/)
* Shortcodes in Widgets - [details](https://development.azurecurve.co.uk/classicpress-plugins/shortcodes-in-widgets/) / [download](https://github.com/azurecurve/azrcrv-shortcodes-in-widgets/releases/latest/)
* SMTP - [details](https://development.azurecurve.co.uk/classicpress-plugins/smtp/) / [download](https://github.com/azurecurve/azrcrv-smtp/releases/latest/)
* Snippets - [details](https://development.azurecurve.co.uk/classicpress-plugins/snippets/) / [download](https://github.com/azurecurve/azrcrv-snippets/releases/latest/)
* String Inspector - [details](https://development.azurecurve.co.uk/classicpress-plugins/string-inspector/) / [download](https://github.com/azurecurve/azrcrv-string-inspector/releases/latest/)
* Strong Password Generator - [details](https://development.azurecurve.co.uk/classicpress-plugins/strong-password-generator/) / [download](https://github.com/azurecurve/azrcrv-strong-password-generator/releases/latest/)
* Tag Cloud - [details](https://development.azurecurve.co.uk/classicpress-plugins/tag-cloud/) / [download](https://github.com/azurecurve/azrcrv-tag-cloud/releases/latest/)
* Taxonomy Index - [details](https://development.azurecurve.co.uk/classicpress-plugins/taxonomy-index/) / [download](https://github.com/azurecurve/azrcrv-taxonomy-index/releases/latest/)
* Taxonomy Order - [details](https://development.azurecurve.co.uk/classicpress-plugins/taxonomy-order/) / [download](https://github.com/azurecurve/azrcrv-taxonomy-order/releases/latest/)
* Theme Switcher - [details](https://development.azurecurve.co.uk/classicpress-plugins/theme-switcher/) / [download](https://github.com/azurecurve/azrcrv-theme-switcher/releases/latest/)
* Timelines - [details](https://development.azurecurve.co.uk/classicpress-plugins/timelines) / [download](https://github.com/azurecurve/azrcrv-timelines/releases/latest/)
* Toggle Show/Hide - [details](https://development.azurecurve.co.uk/classicpress-plugins/toggle-showhide/) / [download](https://github.com/azurecurve/azrcrv-toggle-showhide/releases/latest/)
* Update Admin Menu - [details](https://development.azurecurve.co.uk/classicpress-plugins/update-admin-menu/) / [download](https://github.com/azurecurve/azrcrv-update-admin-menu/releases/latest/)
* URL Shortener - [details](https://development.azurecurve.co.uk/classicpress-plugins/url-shortener/) / [download](https://github.com/azurecurve/azrcrv-url-shortener/releases/latest/)
* Username Protection - [details](https://development.azurecurve.co.uk/classicpress-plugins/username-protection/) / [download](https://github.com/azurecurve/azrcrv-username-protection/releases/latest/)
* View Counter - [details](https://development.azurecurve.co.uk/classicpress-plugins/view-counter/) / [download](https://github.com/azurecurve/azrcrv-view-counter/releases/latest/)
* Widget Announcements - [details](https://development.azurecurve.co.uk/classicpress-plugins/widget-announcements/) / [download](https://github.com/azurecurve/azrcrv-widget-announcements/releases/latest/)