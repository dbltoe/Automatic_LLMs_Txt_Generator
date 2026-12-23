# Changelog

All notable changes to this project are recorded here. This project follows
[Semantic Versioning](https://semver.org/).

## [1.0.9] — 2026-12-22

### Fixed

- A rebuild started by a storefront page view now runs after other plugins
  have attached their observers. It ran before the ones attached at
  breakpoint 999, so the Events section from Scheduled Events Pro was left
  out of llms.txt and llms-full.txt until the next rebuild from the admin.
- EZ-Pages with an internal link are listed with a working address. The link
  was given a second `index.php?main_page=`.

### Upgrading

- Put the `v1.0.9` folder beside the old one, click **Upgrade** in
  Admin > Modules > Plugin Manager, then remove the old folder. Your settings
  are kept, and llms.txt is rebuilt during the upgrade.

## [1.0.8] — 2026-12-22

### Changed

- The page that serves llms.txt and llms-full.txt
  (`index.php?main_page=llms_txt`) now sets its choice between the two to
  true or false in plain steps, instead of keeping the result of comparing
  the request value. It serves the same files as before.
  The Plugins Library's scan read the old line as request data reaching the
  output and listed it.
- Nothing changes in the llms.txt file or in the settings.

### Upgrading

- Put the `v1.0.8` folder beside the old one, click **Upgrade** in
  Admin > Modules > Plugin Manager, then remove the old folder. Your settings
  are kept, and llms.txt is rebuilt during the upgrade.

## [1.0.7] — 2026-12-21

### Fixed

- Names written with HTML codes are listed as the characters they stand for.
  A product named `Widget&trade;` was listed with the code showing; it's now
  listed as Widget™. The same goes for category, brand and page names and
  for the store name, and an HTML tag inside a name is dropped.
- A product with no description is listed with its price alone
  (`: $9.99`). It was listed with the price in parentheses after nothing
  (`: ($9.99)`).

### Upgrading

- Put the `v1.0.7` folder beside the old one, click **Upgrade** in
  Admin > Modules > Plugin Manager, then remove the old folder. Your settings
  are kept, and llms.txt is rebuilt during the upgrade.

## [1.0.6] — 2026-12-21

Tested on Zen Cart 1.5.8, 2.0.1, 2.0.2, 2.1.0, 2.1.1, 2.2.2, 2.2.3, 2.3 and 3.0.0.

### Fixed

- The Settings button on the Tools page opens this plugin's settings again.
  Its address was escaped twice, so it opened the Configuration page without
  them.

### Upgrading

- Put the `v1.0.6` folder beside the old one, click **Upgrade** in
  Admin > Modules > Plugin Manager, then remove the old folder. Your settings
  are kept.

## [1.0.5] — 2026-12-20

Tested on Zen Cart 2.0.2, 2.1.1 and 2.2.3, which are now in the manifest's list of supported versions. No other changes.

### Upgrading

- Put the `v1.0.5` folder beside the old one, click **Upgrade** in
  Admin > Modules > Plugin Manager, then remove the old folder. Your settings
  are kept.

## [1.0.4] — 2026-12-02

Nothing changes in the llms.txt file or in the settings.

### Changed

- **readme.html is replaced by README.md.** The ReadMe button in Plugin
  Manager opens it inside the admin, for superusers only, in its own window
  (`index.php?cmd=llms_txt_readme`); it is no longer a public file under
  `zc_plugins/`. The same README.md is at the root of the download.

### Upgrading

- Put the `v1.0.4` folder beside the old one, click **Upgrade** in
  Admin > Modules > Plugin Manager, then remove the old folder. Your settings
  are kept.
- The guide has a Donations section.
- The author is listed as myZenCartZone.com (dbltoe).

## [1.0.3] — 2026-10-27

Plugin Manager only. Nothing changes in the llms.txt file or in the settings.

### Changed

- **New Settings button in Plugin Manager.** Once the plugin is installed, its
  info panel has a Settings button that opens Configuration > Automatic
  LLMs.txt Generator directly. It isn't shown before Install or after
  Uninstall, and it works on every supported release (v1.5.8 through v3.0.0):
  the installer saves the panel again at Install, Upgrade and Uninstall,
  because v1.5.8, v2.0 and v2.1 otherwise keep the panel they saw first.
- **The buttons are one row: ReadMe | Settings | Forum Thread | GitHub.**
  "Read Me" is now "ReadMe" and "Forum Support Thread" is now "Forum
  Thread", and the forum button now comes before GitHub. The buttons are a
  little narrower (8px side padding, 4px gaps), so all four fit on one line
  from a 1366px-wide window up and the Author line stays where it was.

### Upgrading

- Put the `v1.0.3` folder beside the old one, click **Upgrade** in
  Admin > Modules > Plugin Manager, then remove the old folder.

## [1.0.2] — 2026-10-06

### Changed

- The Plugin ID is now 2455, the ID the Zen Cart Plugins Library assigned on
  6 October 2026. It replaces 2257, which belonged to another plugin, so update
  notices in Plugin Manager now report this plugin. No code or settings
  changes; upgrading is optional and only matters for update notices.

### Upgrading

- Put the `v1.0.2` folder beside the old one, click **Upgrade** in
  Admin > Modules > Plugin Manager, then remove the old folder. On Zen Cart
  2.2 and later, Plugin Manager picks up the new ID by itself.
- On Zen Cart 1.5.8 through 2.1.x, Plugin Manager records the ID only when it
  first lists the plugin. To set it there, run
  `UPDATE plugin_control SET zc_contrib_id = 2455 WHERE unique_key = 'LlmsTxt';`
  in Admin > Tools > Install SQL Patches, which adds your table prefix itself
  (in phpMyAdmin, add the prefix to `plugin_control`). It isn't required.

## [1.0.1] — 2026-09-11

### Fixed

- Plugin Manager on Zen Cart 2.x with PHP 8 could fatal on this plugin's row,
  because the build carried a plugin id the zen-cart.com version server did not
  know. The id is now the one the Plugins Library assigned.
- A store with no name yet gets its host name as the heading instead of a
  blank line.

### Changed

- Renamed to Automatic LLMs.txt Generator: menu entries, configuration group
  and file marker. Settings carry over; the configuration group is renamed in
  place on upgrade.

### Added

- Brands section with product counts, a Robots line when `robots.txt` exists,
  and Markdown escaping of names and descriptions.
- Four notifier events (`NOTIFY_LLMSTXT_COLLECT_END`, `_RENDER_END`, `_SERVE`,
  `_PUBLISHED`) for companion plugins; the Pro edition requires this release.

## [1.0.0] — 2026-09-07

First release.

### Added

- Builds an `llms.txt` ([llmstxt.org](https://llmstxt.org/)) from the store:
  name and summary, optional notes, the shopping-information pages, the
  category tree, brands with product counts, products with prices, and
  published EZ-Pages. Links the sitemap and `robots.txt` when the store has
  them. Optionally an `llms-full.txt` with longer descriptions.
- Names and descriptions are Markdown-escaped, so a product called
  "50% off [Sale]" reads as written instead of breaking the line.
- Two ways to publish, or both: a real file at the store root, or the live page
  `index.php?main_page=llms_txt` behind a one-line rewrite rule.
- Rebuilds when the catalog changes (an admin save flags it; the storefront
  also compares a catalog fingerprint every fifteen minutes), daily, weekly,
  monthly, or only from the Regenerate button.
- Never overwrites an `llms.txt` it did not write, unless told to.
- Admin page under Tools: status, preview, Regenerate, Remove, and the rewrite
  snippet.
- One codebase for Zen Cart v1.5.8 through v3.0.0 on PHP 7.4 through 8.5.

[1.0.8]: https://github.com/dbltoe/Automatic_LLMs_Txt_Generator/releases/tag/v1.0.8
[1.0.7]: https://github.com/dbltoe/Automatic_LLMs_Txt_Generator/releases/tag/v1.0.7
[1.0.6]: https://github.com/dbltoe/Automatic_LLMs_Txt_Generator/releases/tag/v1.0.6
[1.0.5]: https://github.com/dbltoe/Automatic_LLMs_Txt_Generator/releases/tag/v1.0.5
[1.0.4]: https://github.com/dbltoe/Automatic_LLMs_Txt_Generator/releases/tag/v1.0.4
[1.0.3]: https://github.com/dbltoe/Automatic_LLMs_Txt_Generator/releases/tag/v1.0.3
[1.0.2]: https://github.com/dbltoe/Automatic_LLMs_Txt_Generator/releases/tag/v1.0.2
[1.0.1]: https://github.com/dbltoe/Automatic_LLMs_Txt_Generator/releases/tag/v1.0.1
[1.0.0]: https://github.com/dbltoe/Automatic_LLMs_Txt_Generator/releases/tag/v1.0.0
