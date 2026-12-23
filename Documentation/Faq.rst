:navigation-title: FAQ

..  _faq:

================================
Frequently Asked Questions (FAQ)
================================

..  accordion::
    :name: faq

    ..  accordion-item:: How can I install this extension?
        :name: installation
        :header-level: 2
        :show:

        See chapter :ref:`installation`.

    ..  accordion-item:: How can I configure the extension defaults?
        :name: configuration
        :header-level: 2

        This extension ships its own configuration handling through the backend
        module and extension configuration. See :ref:`configuration` for the
        available options and defaults.

    ..  accordion-item:: Why are my default image/logo paths not the old ones?
        :name: image-logo-paths
        :header-level: 2

        Since version 1.0.3, bundled assets are referenced from
        ``Resources/Public/Pictures/`` and defaults in
        ``ext_conf_template.txt`` point to:

        - ``EXT:id_be_login/Resources/Public/Pictures/road.webp``
        - ``EXT:id_be_login/Resources/Public/Pictures/Ideative-logo.svg``

    ..  accordion-item:: Why do I not see the module?
        :name: module-access
        :header-level: 2

        It is reserved for system maintainers, because saving writes the
        settings file of TYPO3. A system maintainer can give this right to
        another administrator in **System > Settings**.

    ..  accordion-item:: Why is my logo or background image not displayed?
        :name: image-not-displayed
        :header-level: 2

        Save the module again: a warning is shown if the file was not found, is
        not public or is on another site. See :ref:`configuration-checks`.

    ..  accordion-item:: How can I change the language of the module?
        :name: module-language
        :header-level: 2

        It follows the language of your backend account. See
        :ref:`configuration-languages`.

    ..  accordion-item:: Where to get help?
        :name: help
        :header-level: 2

        See chapter :ref:`help`.
