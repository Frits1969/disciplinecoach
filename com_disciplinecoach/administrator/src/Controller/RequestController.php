<?php
/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : RequestController.php
 * Path        : administrator/src/Controller/RequestController.php
 * Purpose     : Handles approve, reject and cancel actions for a single
 *               discipline request in the administrator application.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-12-01
 * Modified    : 2026-12-01
 * Version     : 0.1.6
 *
 * Copyright   : Copyright (C) 2026 Frits van Leeuwen
 * License     : GNU General Public License version 2 or later
 *
 * ========================================================================
 */

namespace Fvl\Component\DisciplineCoach\Administrator\Controller;

defined('_JEXEC') or die;

use Fvl\Component\DisciplineCoach\Administrator\Model\RequestModel;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Session\Session;
use RuntimeException;

/**
 * Controller for approve / reject / cancel actions on a request.
 */
class RequestController extends BaseController
{
    /**
     * Approves the discipline request.
     *
     * @return void
     */
    public function approve(): void
    {
        if (!Session::checkToken()) {
            throw new RuntimeException(Text::_('JINVALID_TOKEN_NOTICE'));
        }

        $app = Factory::getApplication();
        $id  = $app->getInput()->getInt('id', 0);

        if ($id > 0) {
            /** @var RequestModel $model */
            $model = $this->getModel('Request', 'Administrator');
            $model->setStatus($id, 'approved');

            $app->enqueueMessage(
                Text::_('COM_DISCIPLINECOACH_REQUEST_APPROVED'),
                'message'
            );
        }

        $this->setRedirect(
            'index.php?option=com_disciplinecoach'
            . '&view=discipline'
            . '&layout=edit'
            . '&request_id=' . $id
        );
    }

    /**
     * Rejects the discipline request.
     *
     * @return void
     */
    public function reject(): void
    {
        if (!Session::checkToken()) {
            throw new RuntimeException(Text::_('JINVALID_TOKEN_NOTICE'));
        }

        $app = Factory::getApplication();
        $id  = $app->getInput()->getInt('id', 0);

        if ($id > 0) {
            /** @var RequestModel $model */
            $model = $this->getModel('Request', 'Administrator');
            $model->setStatus($id, 'rejected');

            $app->enqueueMessage(
                Text::_('COM_DISCIPLINECOACH_REQUEST_REJECTED'),
                'message'
            );
        }

        $this->setRedirect(
            'index.php?option=com_disciplinecoach&view=requests'
        );
    }

    /**
     * Cancels and returns to the requests list.
     *
     * @return void
     */
    public function cancel(): void
    {
        $this->setRedirect(
            'index.php?option=com_disciplinecoach&view=requests'
        );
    }

    /**
     * Returns a request to pending status.
     *
     * @return void
     */
    public function pending(): void
    {
        if (!Session::checkToken())
        {
            throw new RuntimeException(
                Text::_('JINVALID_TOKEN_NOTICE')
            );
        }

        $app = Factory::getApplication();

        $id = $app->getInput()->getInt(
            'id',
            0
        );

        if ($id > 0)
        {
            /** @var RequestModel $model */
            $model = $this->getModel(
                'Request',
                'Administrator'
            );

            $model->setStatus(
                $id,
                'pending'
            );

            $app->enqueueMessage(
                Text::_(
                    'COM_DISCIPLINECOACH_REQUEST_PENDING'
                ),
                'message'
            );
        }

        $this->setRedirect(
            'index.php?option=com_disciplinecoach'
            . '&view=request'
            . '&layout=edit'
            . '&id=' . $id
        );
    }
}
