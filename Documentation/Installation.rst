:navigation-title: Installation

..  _installation:

============
Installation
============

..  _installation-composer:

Install T3 backend login tweaks with Composer
=============================================

Install the extension via Composer:

..  code-block:: bash

    composer require ideative/t3-be-login

See also `Installing extensions, TYPO3 Getting started <https://docs.typo3.org/permalink/t3start:installing-extensions>`_.

After installation:

1. Log in as a system maintainer.
2. Open **System > Login appearance**.
3. Choose your settings and save.

With Composer, the extension is active as soon as it is installed.

Requirements: TYPO3 14.3 LTS and PHP 8.2 to 8.5.

..  _installation-classic:

Install T3 backend login tweaks in Classic Mode
===============================================

Or download the extension from `https://extensions.typo3.org/extension/id_be_login <https://extensions.typo3.org/extension/id_be_login>`_ and install it in
the Extension Manager, then activate it there.

..  _installation-update:

Update to version 1.2
=====================

Existing settings are kept. Three changes may concern you:

- The module is reserved for system maintainers. Other administrators no
  longer see it.
- The remote background is no longer the default, but stays active if it was
  saved before. See :ref:`configuration-remote-background`.
- A footnote or logo alt text stored in the settings of the TYPO3 extension
  ``backend`` now takes priority over the one of the module, like the logo
  already did. If an old text comes back, correct it in the module and save.

..  _installation-uninstall:

Uninstall
=========

The background image, the logo and its alt text, the button color and the
footnote are also saved in the settings of the TYPO3 extension ``backend``.
They stay there after the extension is removed. To get the original login page
back, empty these fields and save **before** you remove the extension, or empty
them later in **System > Settings > Extension Configuration > backend**.
