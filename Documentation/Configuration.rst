:navigation-title: Configuration
..  _configuration:

=============
Configuration
=============

This extension provides a backend module to configure the TYPO3 login
appearance: login form, password reset and multi-factor authentication pages.
Settings are stored in:

..  code-block:: php

    $GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['id_be_login']

The module is available at:

**System > Login appearance**

It is reserved for system maintainers, because saving writes
:file:`config/system/settings.php`.

..  _configuration-overview:

Configuration overview
======================

The module allows you to configure:

- Background source (local path, FAL folder, or remote provider)
- Background image path / FAL folder
- Login logo path and alt text
- Login card background color
- Login button color
- Login box position, opacity, and border radius
- Login footnote

..  _configuration-languages:

Available languages
===================

The module, its help texts and its messages are included in five languages:

- English (default)
- French
- German
- Spanish
- Italian

The module follows the language of your backend account: choose it in
**User Settings > Language**. If it is not in the list, a system maintainer adds
it in **System > Maintenance > Manage Language Packs**. In any other language,
the module is displayed in English.

The texts of the login page itself ("Username", "Password"...) come from TYPO3
and its language packs, not from this extension. The footnote and the alt text
of the logo are displayed as you entered them: they are not translated.

..  _configuration-checks:

Checks on save
==============

- An invalid color is refused: the previous color is kept and a warning is
  shown. Use ``#rgb`` or ``#rrggbb``, or leave the field empty.
- A logo or background file that does not exist, or is not public, is saved with
  a warning. The login page stays usable: it shows a default image, or none.
- A file that is not an image, or a folder without JPG, PNG or WebP image, is
  saved with a warning too.
- Images of another site (``https://...``) are saved with a warning too: the
  Content-Security-Policy of the backend blocks them. Copy the file to your site.
- The footnote is limited to 200 characters, without HTML.
- If :file:`system/settings.php` is not writable, nothing is saved and your
  entries stay in the form.

..  _configuration-backend-extension:

Settings shared with EXT:backend
================================

The extension also keeps shared fields aligned with EXT:backend where
applicable (background image, logo and its alt text, login highlight color,
footnote): saving in the module updates them there.

A value changed in **System > Settings > Extension Configuration > backend**
takes priority over the one of the module, unless it is empty.

..  _configuration-defaults:

Default values (ext_conf_template.txt)
======================================

Current shipped defaults include:

..  code-block:: text

    loginBackgroundSource = local
    loginBackgroundRemoteProvider = picsum
    loginBackgroundImage = EXT:id_be_login/Resources/Public/Pictures/road.webp
    loginBackgroundFalFolder =
    loginLogo = EXT:id_be_login/Resources/Public/Pictures/Ideative-logo.svg
    loginLogoAlt = Idéative
    loginBoxBackgroundColor = #dfe9e5
    loginButtonColor = #6be6b0
    loginBoxPosition = center
    loginBoxOpacity = 0.7
    loginBoxBorderRadius = 24
    loginFootnote = Made with ♥ in Carouge by Idéative

The texts of the login box and of the button are black or white, whichever is
more readable on the chosen color. For the box, this needs an opacity of at
least 50%.


..  _configuration-remote-background:

Remote background providers
===========================

When using the remote background source, the extension supports:

- ``picsum``
- ``danielpetrica``

..  attention::

    The images are loaded by the browser: the chosen service receives the IP
    address of every visitor of the login page. Check that this complies with
    your data protection rules (GDPR, Swiss FADP). Since version 1.2.0, the
    local image is the default; existing settings are kept.

The Content-Security-Policy of the backend allows the hosts of the chosen
service, only on the login pages and only while the remote source is used.

..  _configuration-fal-folder:

FAL folder mode
===============

When the source is set to ``fal_folder``, the extension selects a random image
from direct files in the configured folder and supports the following raster
formats:

- ``jpg``
- ``jpeg``
- ``png``
- ``webp``

If the folder is empty or cannot be read, the bundled image is shown.


Screenshots
===========

..  figure:: Images/Login-screen-tweaks1.jpg
    :alt: Background image tab of the module
    :class: with-border

    Background image: local file, random image of a folder, or remote service.


..  figure:: Images/Login-screen-tweaks2.jpg
    :alt: Login box tab of the module
    :class: with-border

    Login box: position, opacity and corner radius.


..  figure:: Images/Login-screen-tweaks3.jpg
    :alt: Footnote tab of the module
    :class: with-border

    Footnote: plain text of up to 200 characters.
