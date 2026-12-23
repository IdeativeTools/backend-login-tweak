[![TYPO3 14.3 LTS](https://img.shields.io/badge/TYPO3-14.3%20LTS-orange.svg?logo=typo3)](https://get.typo3.org/version/14)
[![PHP](https://img.shields.io/badge/PHP-8.2%20--%208.5-777BB4?logo=php)](https://www.php.net/)
[![License](https://img.shields.io/badge/License-GPL--2.0--or--later-informational)](https://www.gnu.org/licenses/old-licenses/gpl-2.0.html)

<img src="Resources/Public/Icons/Extension.svg" alt="id_be_login extension" width="120px"/>

# id_be_login (Ideative TYPO3 Backend Login Tweak)

**Current release:** `1.2.0` (see `composer.json`).
TYPO3 backend extension that adds a **module for system maintainers** to customize the **administrator login screen** (appearance only; authentication is unchanged).

**Extension key:** `id_be_login`
**Composer package:** `ideative/t3-be-login`

## Requirements

- TYPO3 **14.3 LTS** / **v14.3+** (`typo3/cms-backend`, `typo3/cms-core`, …)
- **PHP 8.2 to 8.5**

## Where to find it

**System → Login appearance** (`/module/system/login-appearance`).
Access: system maintainers only, because saving writes `config/system/settings.php` (same rule as **System → Settings**).

## What you can configure

| Area           | What it does                                                                                                                                                                                                                                                                                                                                                                                                                                 |
|----------------|----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| **Background** | **Local** file path (public resource), **FAL folder** (random JPG/JPEG/PNG/WebP among direct children), or **remote** random image (Lorem Picsum / danielpetrica API). The remote service receives the IP address of every visitor of the login page; CSP allows its hosts only on the login pages and only while this source is used. Unauthenticated FAL reads use a short permission bypass only while resolving a public background URL. |
| **Logo**       | Path to SVG or raster logo; optional alt text.                                                                                                                                                                                                                                                                                                                                                                                               |
| **Colors**     | Login card background (hex or default light/dark), sign-in button highlight color.                                                                                                                                                                                                                                                                                                                                                           |
| **Footnote**   | Plain text below the card (HTML stripped; line breaks kept).                                                                                                                                                                                                                                                                                                                                                                                 |
| **Login box**  | Position (3×3 grid + list), opacity (5% steps), corner radius (px). **Bottom-right** placement adds extra bottom space on wide viewports so the card does not cover the footnote (core positions the footnote absolute bottom-end from 768px up).                                                                                                                                                                                            |
| **About**      | Short description of the extension and publisher contact block (with logo).                                                                                                                                                                                                                                                                                                                                                                  |

Settings are stored in **`$GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['id_be_login']`**.
The appearance applies to the login form and to the password reset and multifactor authentication pages.

**Background image**, **login logo**, its **alt text**, **sign-in button color** and **footnote** are **kept in sync** with the corresponding options in **EXT:backend** (`loginBackgroundImage`, `loginLogo`, `loginLogoAlt`, `loginHighlightColor`, `loginFootnote`) when you save in this module. A value changed there (**System → Settings → Extension Configuration → backend**) takes priority over the one of this module, unless it is empty.

The default background and logo are bundled with the extension:

- `EXT:id_be_login/Resources/Public/Pictures/road.webp`
- `EXT:id_be_login/Resources/Public/Pictures/Ideative-logo.svg`

## Checks on save

- An **invalid color** is refused: the previous one is kept, with a warning.
- A logo or background that is **not found**, **not public** or **on another site** (blocked by the backend CSP) is saved with a warning; the login page stays usable.
- The same goes for a file that is **not an image**, and for a **folder** without JPG, PNG or WebP image.
- If `system/settings.php` is **not writable**, nothing is saved and the entries stay in the form.

## UX details

- **Save** lives in the **document header** (TYPO3 default pattern); the form uses a single POST with form protection. Flash feedback after save uses a **session** flash message so it still appears after the **POST → redirect → GET** flow.
- **“Test in private browsing”** in the header links to the backend login URL and includes a tooltip explaining how to open it in a private/incognito window to preview without the current session.
- Backend **color scheme** (light/dark) is reflected on the login page via a **cookie** set while a backend user is logged in, so the login card matches TYPO3’s theme when appropriate.
- The module **settings UI** (tabs, segmented background-source controls, buttons) relies on **core backend / Bootstrap styling** so **light and dark** backend themes stay readable. Layout-only tweaks live in `Resources/Public/Css/be-login-settings(.min).css` (color picker width, login-box position grid).

## Languages

The module, its help texts and its messages are included in five languages (files in `Resources/Private/Language/`):

| Language          | Files                                                    |
|-------------------|----------------------------------------------------------|
| English (default) | `locallang_be.xlf`, `Modules/login_appearance.xlf`       |
| French            | `fr.locallang_be.xlf`, `Modules/fr.login_appearance.xlf` |
| German            | `de.locallang_be.xlf`, `Modules/de.login_appearance.xlf` |
| Spanish           | `es.locallang_be.xlf`, `Modules/es.login_appearance.xlf` |
| Italian           | `it.locallang_be.xlf`, `Modules/it.login_appearance.xlf` |

The module follows the language of the backend account (**User Settings → Language**), and falls back to English. The texts of the login page itself come from TYPO3 and its language packs.

## Installation

Via Composer (path or VCS repository as in your project):

```bash
composer require ideative/t3-be-login:^1.2
```

The extension is active as soon as it is installed with Composer (without Composer, activate it in the Extension Manager). Then open **System → Login appearance** as a system maintainer.

## Uninstall

The settings shared with **EXT:backend** (background image, logo, alt text, button color, footnote) stay there after the extension is removed. Empty these fields and save **before** removing it to get the original login page back.

## License

GPL-2.0-or-later (see `composer.json`).
