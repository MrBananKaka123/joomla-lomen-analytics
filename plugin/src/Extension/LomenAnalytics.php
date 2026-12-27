<?php

/**
 * @package     Lomen.Plugin
 * @subpackage  System.lomenanalytics
 *
 * @copyright   (C) 2026 Lomen <https://lomenanalytics.com>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Lomen\Plugin\System\LomenAnalytics\Extension;

use Joomla\CMS\Event\Application\BeforeCompileHeadEvent;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\SubscriberInterface;

\defined('_JEXEC') or die('Restricted access');

/**
 * Adds the Lomen Analytics script tag to public pages.
 */
final class LomenAnalytics extends CMSPlugin implements SubscriberInterface
{
    private const SCRIPT = 'https://lomenanalytics.com/api/public/track.js';

    public static function getSubscribedEvents(): array
    {
        return ['onBeforeCompileHead' => 'addScript'];
    }

    public function addScript(BeforeCompileHeadEvent $event): void
    {
        $app      = $event->getApplication();
        $document = $event->getDocument();
        $siteId   = $this->siteId();

        // Public HTML pages only. tmpl=component is used for pop-ups and print views, not for page visits.
        if (
            $siteId === null || !$app->isClient('site') || $document->getType() !== 'html'
            || $app->getInput()->getCmd('tmpl') === 'component'
        ) {
            return;
        }

        // An empty version keeps Joomla from adding its own version string to the address.
        $document->getWebAssetManager()->registerAndUseScript(
            'plg_system_lomenanalytics.track',
            self::SCRIPT,
            ['version' => ''],
            ['defer' => true, 'data-site-id' => $siteId]
        );
    }

    /**
     * The site ID, or null when it is missing or is not one. A whole pasted snippet works too.
     */
    private function siteId(): ?string
    {
        $value = trim((string) $this->params->get('site_id', ''));

        if (preg_match('/data-site-id\s*=\s*["\']?([\w-]+)/', $value, $match)) {
            $value = $match[1];
        }

        return preg_match('/^[\w-]{1,64}$/D', $value) ? $value : null;
    }
}
