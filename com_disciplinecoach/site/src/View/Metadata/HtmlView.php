<?php
/**
 * DisciplineCoach — moderator metadata management view.
 *
 * @version 0.2.2
 * @copyright Copyright (C) 2026 Frits van Leeuwen
 * @license GNU General Public License version 2 or later
 */

namespace Fvl\Component\DisciplineCoach\Site\View\Metadata;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Router\Route;
use RuntimeException;

class HtmlView extends BaseHtmlView
{
    protected object $discipline;
    protected array $languages = [];
    protected array $items = [];
    protected string $backUrl = '';

    public function display($tpl = null): void
    {
        $application = Factory::getApplication();
        $disciplineId = $application->getInput()->getInt('discipline_id');
        $model = $this->getModel('Metadata');
        if ($model === null) {
            throw new RuntimeException('Metadata model could not be loaded.');
        }

        $this->discipline = $model->getDiscipline($disciplineId);
        $this->languages = $model->getLanguages();
        $this->items = $this->getLayout() === 'materials'
            ? $model->getMaterials($disciplineId)
            : $model->getTags($disciplineId);
        $this->backUrl = Route::_(
            'index.php?option=com_disciplinecoach&view=disciplines',
            false
        );
        $application->getDocument()->addStyleSheet(
            Uri::root(true) . '/media/com_disciplinecoach/css/disciplines-site.css?v=20261220'
        );

        parent::display($tpl);
    }
}
