<?php
/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : Router.php
 * Path        : site/src/Service/Router.php
 * Purpose     : Preserves a valid component menu Itemid for the target
 *               language when building frontend DisciplineCoach routes
 *               without altering query parameter routing.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-12-16
 * Modified    : 2026-12-20
 * Version     : 0.2.2
 *
 * Copyright   : Copyright (C) 2026 Frits van Leeuwen
 * License     : GNU General Public License version 2 or later
 *
 * ========================================================================
 */

namespace Fvl\Component\DisciplineCoach\Site\Service;

defined('_JEXEC') or die;

use Fvl\Component\DisciplineCoach\Site\Helper\AssociationHelper;
use Joomla\CMS\Application\CMSApplicationInterface;
use Joomla\CMS\Categories\CategoryFactoryInterface;
use Joomla\CMS\Component\Router\RouterBase;
use Joomla\CMS\Language\LanguageHelper;
use Joomla\CMS\Menu\AbstractMenu;
use Joomla\Database\DatabaseInterface;

/**
 * Frontend router for DisciplineCoach.
 */
class Router extends RouterBase
{
    /**
     * Constructor matching Joomla's RouterFactory signature.
     *
     * @param CMSApplicationInterface       $application     Application object.
     * @param AbstractMenu                  $menu            Menu object.
     * @param CategoryFactoryInterface|null $categoryFactory Unused category factory.
     * @param DatabaseInterface|null        $db              Unused database connector.
     */
    public function __construct(
        CMSApplicationInterface $application,
        AbstractMenu $menu,
        ?CategoryFactoryInterface $categoryFactory = null,
        ?DatabaseInterface $db = null
    ) {
        parent::__construct($application, $menu);
    }

    /**
     * Ensures frontend view URLs keep a valid DisciplineCoach Itemid for
     * the target language so active menu and language context are not lost.
     *
     * @param array $query Query parameters being built into a route.
     *
     * @return array
     */
    public function preprocess($query)
    {
        if (($query['option'] ?? '') !== 'com_disciplinecoach') {
            return $query;
        }

        $view = trim((string) ($query['view'] ?? ''));

        if ($view === '') {
            return $query;
        }

        $targetLanguage = trim((string) ($query['lang'] ?? ''));

        if ($targetLanguage === '' || $targetLanguage === '*') {
            $targetLanguage = (string) $this->app->getLanguage()->getTag();
        } else {
            $sefs = LanguageHelper::getLanguages('sef');

            if (is_array($sefs) && isset($sefs[$targetLanguage])) {
                $targetLanguage = (string) $sefs[$targetLanguage]->lang_code;
            }
        }

        $existingItemId = (int) ($query['Itemid'] ?? 0);
        $existingItem   = $existingItemId > 0 ? $this->menu->getItem($existingItemId) : null;

        if (
            $existingItem !== null
            && ($existingItem->component ?? '') === 'com_disciplinecoach'
            && (
                (string) ($existingItem->language ?? '') === '*'
                || (string) ($existingItem->language ?? '') === $targetLanguage
            )
        ) {
            return $query;
        }

        $fallbackViews = match ($view) {
            'exercise'  => ['exercises', 'disciplines'],
            'exercises' => ['disciplines'],
            'request'   => ['disciplines'],
            'metadata'  => ['disciplines'],
            default     => [],
        };

        $resolvedItemId = AssociationHelper::resolveMenuItemId(
            $targetLanguage,
            $view,
            $fallbackViews
        );

        if ($resolvedItemId > 0) {
            $query['Itemid'] = $resolvedItemId;
        }

        return $query;
    }

    /**
     * Keeps component query parameters as standard query arguments so
     * existing view, layout, id and discipline_id routes remain untouched.
     *
     * @param array &$query Query parameters.
     *
     * @return array
     */
    public function build(&$query): array
    {
        return [];
    }

    /**
     * Parses route segments without altering query-parameter based URLs.
     *
     * @param array &$segments Route segments.
     *
     * @return array
     */
    public function parse(&$segments): array
    {
        return [];
    }
}
