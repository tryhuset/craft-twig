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

You can also activate the plugin via migrations:
```
<?php
namespace craft\contentmigrations;

use Craft;
use craft\db\Migration;

/**
 * Generated migration
 */
class m180601_120000_migration_apt_craft_twig extends Migration
{
	/**
	 * Any migration code in here is wrapped inside of a transaction.
	 * Returning false will rollback the migration
	 *
	 * @return bool
	 */
	public function safeUp()
	{
        return Craft::$app->plugins->installPlugin('apt-craft-twig');
    }

    public function safeDown()
    {
        echo "m180601_120000_migration_apt_craft_twig cannot be reverted.\n";
        return false;
    }
}
```

## Twig Roadmap

When releasing patches and new functionality, remember to increase version-number in
`composer.json` and create a similar tag in Gitlab.
