<?php
/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : HtmlView.php
 * Path        : site/src/View/Exercises/HtmlView.php
 * Purpose     : Prepares and displays the frontend exercises overview
 *               for the discipline selected by the current trainer.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-12-04
 * Modified    : 2026-12-11
 * Version     : 0.2.0
 *
 * Copyright   : Copyright (C) 2026 Frits van Leeuwen
 * License     : GNU General Public License version 2 or later
 *
 * ========================================================================
 */

namespace Fvl\Component\DisciplineCoach\Site\View\Exercises;

defined('_JEXEC') or die;

use Exception;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Pagination\Pagination;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\Component\Users\Site\Helper\RouteHelper;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;
use RuntimeException;

/**
 * Frontend HTML view for the exercises overview.
 *
 * The view displays exercises for the selected discipline. Access to the
 * discipline is verified by the model before the template is rendered.
 */
class HtmlView extends BaseHtmlView
{
    /**
     * Selected discipline.
     *
     * @var object|null
     */
    protected ?object $discipline = null;

    /**
     * Available tags for the active discipline.
     *
     * @var array
     */
    protected array $disciplineTags = [];

    /**
     * Exercises for the selected discipline.
     *
     * @var array
     */
    protected array $items = [];

    /**
     * Current trainer user ID.
     *
     * @var int
     */
    protected int $userId = 0;

    /**
     * Pagination for the exercises overview.
     *
     * @var Pagination|null
     */
    protected ?Pagination $pagination = null;

    /**
     * URL back to the discipline selection page.
     *
     * @var string
     */
    protected string $disciplinesUrl = '';

    /**
     * Displays the exercises overview.
     *
     * @param string|null $template Template name.
     *
     * @return void
     *
     * @throws Exception
     */
    public function display($template = null): void
    {
        $application = Factory::getApplication();
        $identity    = $application->getIdentity();
        $this->userId = (int) ($identity->id ?? 0);

        if ($this->userId === 0) {
            $returnUrl = base64_encode(
                Uri::getInstance()->toString()
            );

            $loginUrl = Route::_(
                RouteHelper::getLoginRoute($returnUrl),
                false
            );

            $application->redirect(
                $loginUrl,
                Text::_(
                    'COM_DISCIPLINECOACH_LOGIN_TO_ACCESS_EXERCISES'
                )
            );

            return;
        }

        $model = $this->getModel();

        if ($model === null) {
            throw new RuntimeException(
                Text::_('COM_DISCIPLINECOACH_MODEL_NOT_FOUND'),
                500
            );
        }

        $this->discipline = $model->getDiscipline();

        if ($this->discipline === null) {
            throw new RuntimeException(
                Text::_(
                    'COM_DISCIPLINECOACH_DISCIPLINE_ACCESS_DENIED'
                ),
                403
            );
        }

        $items = $model->getItems();

        if ($items === false) {
            throw new RuntimeException(
                Text::_(
                    'COM_DISCIPLINECOACH_EXERCISES_COULD_NOT_BE_LOADED'
                ),
                500
            );
        }

        $this->items          = $items;
        $disciplineId         = (int) ($this->discipline->id ?? 0);
        $this->disciplineTags = $this->loadDisciplineTags($disciplineId);
        $this->attachTagIdsToItems($this->items);
        $this->pagination     = $model->getPagination();

        $this->disciplinesUrl = Route::_(
            'index.php?option=com_disciplinecoach'
            . '&view=disciplines'
        );

        $this->prepareDocument();

        parent::display($template);
    }

    /**
     * Prepares the browser document title.
     *
     * @return void
     */
    protected function prepareDocument(): void
    {
        $application = Factory::getApplication();
        $menu        = $application->getMenu()->getActive();

        $disciplineTitle = trim(
            (string) ($this->discipline->title ?? '')
        );

        if ($disciplineTitle === '') {
            $title = Text::_(
                'COM_DISCIPLINECOACH_EXERCISES'
            );
        } else {
            $title = Text::sprintf(
                'COM_DISCIPLINECOACH_EXERCISES_FOR_DISCIPLINE',
                $disciplineTitle
            );
        }

        if (
            $menu !== null
            && trim((string) $menu->title) !== ''
        ) {
            $menuTitle = trim((string) $menu->title);

            if ($menuTitle !== $title) {
                $title .= ' - ' . $menuTitle;
            }
        }

        Factory::getApplication()
            ->getDocument()
            ->setTitle($title);
    }

    /**
     * Loads published tags belonging to the active discipline.
     *
     * @param int $disciplineId Active discipline ID.
     *
     * @return array
     */
    protected function loadDisciplineTags(int $disciplineId): array
    {
        if ($disciplineId <= 0) {
            return [];
        }

        $db          = Factory::getContainer()->get(DatabaseInterface::class);
        $parentAlias = 'dc-discipline-' . $disciplineId;
        $published   = 1;

        $query = $db->createQuery()
            ->select(
                [
                    $db->quoteName('child.id'),
                    $db->quoteName('child.title'),
                ]
            )
            ->from($db->quoteName('#__tags', 'child'))
            ->innerJoin(
                $db->quoteName('#__tags', 'parent')
                . ' ON ' . $db->quoteName('child.lft') . ' > ' . $db->quoteName('parent.lft')
                . ' AND ' . $db->quoteName('child.rgt') . ' < ' . $db->quoteName('parent.rgt')
            )
            ->where($db->quoteName('parent.alias') . ' = :parent_alias')
            ->where($db->quoteName('parent.published') . ' = :parent_published')
            ->where($db->quoteName('child.published') . ' = :child_published')
            ->order($db->quoteName('child.title') . ' ASC')
            ->bind(':parent_alias', $parentAlias, ParameterType::STRING)
            ->bind(':parent_published', $published, ParameterType::INTEGER)
            ->bind(':child_published', $published, ParameterType::INTEGER);

        $db->setQuery($query);
        $rows = $db->loadObjectList();

        if (!is_array($rows)) {
            return [];
        }

        return array_map(
            static fn ($row): array => [
                'id'    => (int) $row->id,
                'title' => (string) $row->title,
            ],
            $rows
        );
    }

    /**
     * Attaches tag IDs per exercise item from #__contentitem_tag_map.
     *
     * @param array $items Exercise items.
     *
     * @return void
     */
    protected function attachTagIdsToItems(array $items): void
    {
        $ids = [];

        foreach ($items as $item) {
            $id = (int) ($item->id ?? 0);
            if ($id > 0) {
                $ids[$id] = $id;
            }
        }

        if ($ids === []) {
            return;
        }

        $db        = Factory::getContainer()->get(DatabaseInterface::class);
        $typeAlias = 'com_disciplinecoach.exercise';
        $idList    = array_values($ids);

        $query = $db->createQuery()
            ->select(
                [
                    $db->quoteName('content_item_id'),
                    $db->quoteName('tag_id'),
                ]
            )
            ->from($db->quoteName('#__contentitem_tag_map'))
            ->where($db->quoteName('type_alias') . ' = :type_alias')
            ->whereIn($db->quoteName('content_item_id'), $idList)
            ->bind(':type_alias', $typeAlias, ParameterType::STRING);

        $db->setQuery($query);
        $mappings = $db->loadObjectList();

        $tagsByItem = [];

        if (is_array($mappings)) {
            foreach ($mappings as $map) {
                $itemId = (int) $map->content_item_id;
                $tagId  = (int) $map->tag_id;
                $tagsByItem[$itemId][] = $tagId;
            }
        }

        foreach ($items as $item) {
            $itemId       = (int) ($item->id ?? 0);
            $item->tagIds = array_values(array_unique($tagsByItem[$itemId] ?? []));
        }
    }
}
