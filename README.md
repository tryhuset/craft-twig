# Twig plugin for Craft CMS 3.x

This is a generic plugin to extend Twig in Craft CMS 3

## Requirements

This plugin requires Craft CMS 3.0.9 or later.

## Installation

To install the plugin, follow these instructions.

1. Open your terminal and go to your Craft project:

        cd /path/to/project
2. Add the following to `composer.json`
```
"repositories": [
    {
      "type": "vcs",
      "url": "https://git1.apt.no/open/craft-twig.git"
    }
  ],
```          

3. Then tell Composer to load the plugin:

        composer require apt/craft-twig

3. In the Control Panel, go to Settings → Plugins and click the “Install” button for Twig.

## Twig Roadmap

When releasing patches and functionality, remember to increase version-number in
`composer.json` and create a similar tag in Gitlab.
