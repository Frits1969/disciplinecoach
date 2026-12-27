<?php
/**
 * DisciplineCoach — frontend moderator metadata actions.
 *
 * @version 0.2.3
 * @modified 2026-12-26
 * @copyright Copyright (C) 2026 Frits van Leeuwen
 * @license GNU General Public License version 2 or later
 */

namespace Fvl\Component\DisciplineCoach\Site\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Router\Route;
use RuntimeException;
use Throwable;

class MetadataController extends BaseController
{
    public function saveTag(): void
    {
        $this->checkToken();
        $data = Factory::getApplication()->getInput()->post->get('translations', [], 'array');
        $disciplineId = Factory::getApplication()->getInput()->post->getInt('discipline_id');
        $tagId = Factory::getApplication()->getInput()->post->getInt('tag_id');

        $this->runMetadataAction(
            'tags',
            $disciplineId,
            function ($model) use ($disciplineId, $tagId, $data): void {
                $model->saveTag($disciplineId, $tagId, $data);
            },
            Text::_('COM_DISCIPLINECOACH_METADATA_SAVED')
        );
    }

    public function deleteTag(): void
    {
        $this->checkToken();
        $input = Factory::getApplication()->getInput();
        $disciplineId = $input->post->getInt('discipline_id');
        $tagId = $input->post->getInt('tag_id');

        $this->runMetadataAction(
            'tags',
            $disciplineId,
            function ($model) use ($disciplineId, $tagId): void {
                $model->deleteTag($disciplineId, $tagId);
            },
            Text::_('COM_DISCIPLINECOACH_METADATA_DELETED')
        );
    }

    public function saveMaterial(): void
    {
        $this->checkToken();
        $input = Factory::getApplication()->getInput();
        $disciplineId = $input->post->getInt('discipline_id');
        $materialIds = $input->post->get('material_ids', [], 'array');
        $translations = $input->post->get('translations', [], 'array');
        $imageFile = $input->files->get('material_image', [], 'array');

        $this->runMetadataAction(
            'materials',
            $disciplineId,
            function ($model) use ($disciplineId, $materialIds, $translations, $imageFile): void {
                $model->saveMaterial($disciplineId, $materialIds, $translations, $imageFile);
            },
            Text::_('COM_DISCIPLINECOACH_METADATA_SAVED')
        );
    }

    public function createMaterial(): void
    {
        $this->checkToken();
        $input = Factory::getApplication()->getInput();
        $disciplineId = $input->post->getInt('discipline_id');
        $translations = $input->post->get('translations', [], 'array');
        $imageFile = $input->files->get('material_image', [], 'array');

        $this->runMetadataAction(
            'materials',
            $disciplineId,
            function ($model) use ($disciplineId, $translations, $imageFile): void {
                $model->createMaterial($disciplineId, $translations, $imageFile);
            },
            Text::_('COM_DISCIPLINECOACH_METADATA_SAVED')
        );
    }

    public function deleteMaterial(): void
    {
        $this->checkToken();
        $input = Factory::getApplication()->getInput();
        $disciplineId = $input->post->getInt('discipline_id');
        $materialIds = $input->post->get('material_ids', [], 'array');

        $this->runMetadataAction(
            'materials',
            $disciplineId,
            function ($model) use ($disciplineId, $materialIds): void {
                $model->deleteMaterial($disciplineId, $materialIds);
            },
            Text::_('COM_DISCIPLINECOACH_METADATA_DELETED')
        );
    }

    private function runMetadataAction(string $layout, int $disciplineId, callable $operation, string $successMessage): void
    {
        $application = Factory::getApplication();
        try {
            if ((int) ($application->getIdentity()->id ?? 0) <= 0) {
                throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_LOGIN_REQUIRED'), 403);
            }

            $model = $this->getModel('Metadata', 'Site');
            if ($model === null) {
                throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_METADATA_SAVE_FAILED'), 500);
            }

            $operation($model);
            $application->enqueueMessage($successMessage, 'message');
        } catch (Throwable $exception) {
            $application->enqueueMessage(
                trim($exception->getMessage()) ?: Text::_('COM_DISCIPLINECOACH_METADATA_SAVE_FAILED'),
                'error'
            );
        }

        $url = 'index.php?option=com_disciplinecoach&view=metadata&layout=' . rawurlencode($layout)
            . '&discipline_id=' . $disciplineId;
        $this->setRedirect(Route::_($url, false));
    }
}
