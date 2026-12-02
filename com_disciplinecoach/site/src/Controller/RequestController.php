<?php
/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : RequestController.php
 * Path        : site/src/Controller/RequestController.php
 * Purpose     : Processes frontend discipline requests submitted by trainers.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-11-29
 * Modified    : 2026-11-29
 * Version     : 0.1.6
 *
 * Copyright   : Copyright (C) 2026 Frits van Leeuwen
 * License     : GNU General Public License version 2 or later
 *
 * ========================================================================
 */

namespace Fvl\Component\DisciplineCoach\Site\Controller;

defined('_JEXEC') or die;

use Fvl\Component\DisciplineCoach\Site\Model\RequestModel;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Session\Session;
use RuntimeException;
use Throwable;

/**
 * Discipline request controller.
 */
class RequestController extends BaseController
{
    /**
     * Saves a discipline request.
     *
     * @return void
     */
    public function save(): void
    {
        if (!Session::checkToken())
        {
            throw new RuntimeException(
                Text::_('JINVALID_TOKEN')
            );
        }

        $application = Factory::getApplication();

        try
        {
            $input = $application->getInput();

            $user = Factory::getApplication()
                ->getIdentity();

            if ((int) $user->id === 0)
            {
                throw new RuntimeException(
                    Text::_(
                        'COM_DISCIPLINECOACH_LOGIN_REQUIRED'
                    )
                );
            }

            $data = [
                'user_id' => (int) $user->id,

                'discipline_name' => trim(
                    $input->post->getString(
                        'discipline_name'
                    )
                ),

                'request_text' => trim(
                    $input->post->getString(
                        'request_text'
                    )
                ),

                'wants_moderator' => $input->post->getInt(
                    'wants_moderator',
                    0
                ),
            ];

            $model = new RequestModel();

            $model->saveRequest($data);

            $application->enqueueMessage(
                Text::_(
                    'COM_DISCIPLINECOACH_REQUEST_SAVED'
                ),
                'message'
            );

            $itemId = $input->getInt('Itemid', 0);
            $redirectUrl = 'index.php?option=com_disciplinecoach&view=disciplines';

            if ($itemId > 0)
            {
                $redirectUrl .= '&Itemid=' . $itemId;
            }

            $this->setRedirect(
                Route::_($redirectUrl, false)
            );
        }
        catch (Throwable $exception)
        {
            $application->enqueueMessage(
                $exception->getMessage(),
                'error'
            );

            $itemId = $application->getInput()->getInt('Itemid', 0);
            $errorRedirectUrl = 'index.php?option=com_disciplinecoach&view=request';

            if ($itemId > 0)
            {
                $errorRedirectUrl .= '&Itemid=' . $itemId;
            }

            $this->setRedirect(
                Route::_($errorRedirectUrl, false)
            );
        }
    }
}
