# Changelog

All notable changes to this project are documented in this file.

## [1.2.0] - 2026-12-23

### Added

- **Languages:** German, Spanish and Italian, in addition to English and French.

### Changed

- **Access:** the module is reserved for system maintainers, because saving writes `config/system/settings.php`.
- **PHP 8.2 to 8.5:** the extension no longer requires PHP 8.4. Typed class constants (PHP 8.3+) replaced by untyped ones, values unchanged.
- **Local background by default:** the bundled image replaces the remote service, which received the IP address of every visitor of the login page. Existing settings are kept.
- **Content-Security-Policy:** the hosts of the remote service are allowed only on the login pages, only while the remote source is used, and only those of the chosen service (`PolicyMutatedEvent` listener instead of `ContentSecurityPolicies.php`).
- **Color scheme of the login page:** set with CSS instead of rewriting the `<html>` tag through a protected `PageRenderer` property.
- **Icon:** redrawn as an outline, like the TYPO3 v14 icons; it follows the text and accent colors of every backend theme, in light and dark mode.
- **Module:** `typo3:tab:shown` event instead of the deprecated `shown.bs.tab`.
- **FAL folder:** no default folder anymore; existing settings are kept.
- **Settings:** those of the extension and of EXT:backend are written at once.
- **`composer.json`:** `providesPackages` declared, for TYPO3 without Composer.
- **License:** the `LICENSE` file is the GPL version 2, as declared in `composer.json` (GPL-2.0-or-later).

### Fixed

- **Password reset and multifactor authentication pages:** same appearance as the login form.
- **Footnote and logo alt text:** can be emptied; both are kept in sync with the EXT:backend settings, whose value takes priority as for the logo.
- **Footnote:** only its background is transparent, the text stays readable; length limit of 200 characters applied on save, without cutting a character.
- **About tab:** line breaks of the address.
- **Login box with a custom color:** the texts, fields and bundled logo stay readable in dark and light mode.
- **Sign-in button:** black or white text, whichever is more readable on the chosen color.
- **Module:** switching the background source no longer loses the unsaved changes.
- **FAL folder:** images of non-public storages are displayed (their link was altered in the CSS).
- **Color scheme cookie:** follows the default or imposed color scheme of user TSconfig.
- **Texts:** default opacity is 70%, not 55%.
- **Invalid color:** no longer erased silently, the previous color is kept and a warning is shown.
- **Logo and background:** warning on save when the file is not found, not public, not an image or on another site, or when the folder has no usable image.
- **Failed save:** the entered values stay in the form.
- **Position grid:** visible radio buttons and keyboard focus, colors of the backend theme.
- **Documentation:** new screenshots, checks on save, update and uninstall; image paths, forum link and titles.

### Removed

- Unused method `LoginBackgroundSource::optionsForForm()`.

## [1.1.1] - 2026-05-17

- **First public version for TER**

## [1.0.3] - 2026-05-10

### Fixed

- **Bundled background fallback path:** `LoginStyleApplicator` now resolves the built-in image from `Resources/Public/Pictures/road.webp` (new directory structure).

### Changed

- **Default extension configuration values:** `loginBackgroundImage` and `loginLogo` now point to bundled `EXT:id_be_login/Resources/Public/Pictures/*` assets.
- **Version bump:** `composer.json` updated to `1.0.3`.


## [1.0.2] - 2026-04-22

### Fixed

- **Login appearance module (dark mode):** Tabs and background-source controls no longer use custom CSS that forced light-theme nav colors on TYPO3 semantic tokens; the UI now uses core `.nav-tabs`, `.btn-group`, `btn-default`, and `active` so contrast is correct in light and dark backend schemes.
- **Flash messages:** Save / error messages after submitting the settings form are queued with **`storeInSession: true`** so they still show after the **303 redirect** (PRG).
- **Login box “bottom right”:** From **768px** viewport width up, the main container gets extra **bottom padding** so the login card sits above TYPO3’s **absolutely positioned footnote** (`inset-inline-end` / bottom corner), avoiding overlap.

### Changed

- **Public CSS:** Renamed `login-appearance-backend(.min).css` → **`be-login-settings(.min).css`** (clearer name; new URL helps caches pick up the updated bundle).

## [1.0.1] - 2026-04-20

### Fixed

- **Fluid:** Inline `<style>` blocks in `LoginAppearance.html` contained `{` / `}` that Fluid parsed as template syntax, so placeholders such as `{loginBackgroundSwitchToLocalUri}` were output literally. Styles were moved out of the template (see below).
- **Login box position grid:** Each cell is now a `<label>` around the radio so the clickable and hover area matches the full square (not only the small input).

### Changed

- **Backend CSS:** Module-specific rules live in `Resources/Public/Css/be-login-settings.css`; the backend loads `be-login-settings.min.css`. Covers color-picker width and position grid layout (tabs/buttons use core backend styles as of **1.0.2**).
- **Login appearance UI (1.0.1):** Custom gray/purple chrome for tabs and background-source buttons; **superseded in 1.0.2** by core styling for theme compatibility.
- **Forms:** Removed obsolete `autocorrect` attributes from backend color picker inputs.
- **JavaScript:** Production loads minified ES modules (`login-appearance-tabs.min.js`, `login-fal-folder-picker.min.js`); sources are kept alongside for editing.

## [1.0.0] - 2026-04-19

### Added

- Backend module **Login appearance** under System (admin): tabbed UI for background (local / FAL / remote), logo, colors, footnote, login box layout, and **About** (extension summary + publisher info with SVG logo).
- **Document header** Save action and **private browsing** preview link with tooltip.
- **Alignment** of shared fields with **EXT:backend** extension configuration (`loginBackgroundImage`, `loginLogo`, `loginHighlightColor` ↔ module fields).
- **French translations** for backend labels: `fr.locallang_be.xlf`, `Modules/fr.login_appearance.xlf`.
- Remote background **Content-Security-Policy** mutations for required image hosts.
- **Backend color scheme cookie** middleware so the login page can follow light/dark preference when possible.
- Shared **`LoginHexColor`** helper and small refactors in services/controller (no functional change intended).
