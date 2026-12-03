Changelog
=========

2.0.0 (Unreleased)
------------------
- Enh: Compatibility with HumHub 1.20 (new notification settings page, content card); HumHub 1.19 is no longer supported (use the 1.x versions)
- Enh: Saving the configuration updates the notification settings of the users by batches (one membership query per 500 users instead of one, plus a spaces query, per user), so it no longer times out on large platforms
- Enh: Adding a member to a space no longer loads the list of all the spaces when "Notify Users for all Spaces" is on
- Fix: With "Notify Users for all Spaces" on, the creator of a new space did not get the space's "New Content" notifications enabled (regression of the previous line, never released)
- Enh: Automated code refactoring for HumHub 1.18 using Rector

1.3.0 (July 16, 2026)
------------------
- Fix: Compatibility with HumHub 1.19

1.2.1 (June 26, 2026)
--------------------
- Fix: Config crashes when no Spaces are selected in the picker field

1.2.0 (June 26, 2026)
--------------------
- Enh: Added "Notify Users for all Spaces" settings
- Enh: Hide the Spaces picker default notification on new content created in the notification settings form, as it is replaced by the module configuration.

1.1.0 (August 31, 2025)
--------------------
- Enh: Migration to Bootstrap 5 for HumHub 1.18

1.0.1 (April 12, 2025)
--------------------
- Fix #1: Remove admin button, better wording, and change event

1.0.0 (April 10, 2025)
--------------------
- Enh: Initial release
