<?php

/**
 * @package     Lomen.Plugin
 * @subpackage  System.lomenanalytics
 *
 * @copyright   (C) 2026 Lomen <https://lomenanalytics.com>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

\defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Lomen\Plugin\System\LomenAnalytics\Extension\LomenAnalytics;

return new class () implements ServiceProviderInterface {
    public function register(Container $container): void
    {
        $container->set(
            PluginInterface::class,
            function (Container $container) {
                $plugin = new LomenAnalytics((array) PluginHelper::getPlugin('system', 'lomenanalytics'));
                $plugin->setApplication(Factory::getApplication());

                return $plugin;
            }
        );
    }
};
