<?php
/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : default.php
 * Path        : site/tmpl/disciplines/default.php
 * Purpose     : Displays the frontend discipline selection page.
 *               Registered users can select multiple disciplines.
 *               Saved disciplines can open the activity choice dialog.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-11-11
 * Modified    : 2026-12-07
 * Version     : 0.2.0
 *
 * Copyright   : Copyright (C) 2026 Frits van Leeuwen
 * License     : GNU General Public License version 2 or later
 *
 * ========================================================================
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

$document = Factory::getApplication()->getDocument();

$document->addStyleSheet(
    Uri::root(true)
    . '/media/com_disciplinecoach/css/disciplines-site.css'
);

$document->addScript(
    Uri::root(true)
    . '/media/com_disciplinecoach/js/disciplines-selection.js',
    [],
    ['defer' => true]
);

$selectedItems   = [];
$unselectedItems = [];

foreach ($this->items as $item) {
    if ((int) $item->selected === 1) {
        $selectedItems[] = $item;
    } else {
        $unselectedItems[] = $item;
    }
}

$items = array_merge(
    $selectedItems,
    $unselectedItems
);

$pendingRequests = $this->pendingRequests ?? [];

$requestUrl = 'index.php?option=com_disciplinecoach&view=request';

$currentItemId = Factory::getApplication()
    ->getInput()
    ->getInt('Itemid', 0);

if ($currentItemId > 0) {
    $requestUrl .= '&Itemid=' . $currentItemId;
}

$requestUrl = Route::_(
    $requestUrl
);

$application = Factory::getApplication();
$activeLanguage = $application
    ->getLanguage()
    ->getTag();

$exercisesItemId = 0;

$menuItems = $application
    ->getMenu()
    ->getItems(
        'component',
        'com_disciplinecoach'
    );

foreach ($menuItems as $menuItem) {
    $menuLink = (string) ($menuItem->link ?? '');

    parse_str(
        (string) parse_url($menuLink, PHP_URL_QUERY),
        $menuQuery
    );

    $menuView = (string) ($menuQuery['view'] ?? '');

    if (
        $menuView === 'exercises'
        && (string) $menuItem->language === $activeLanguage
    ) {
        $exercisesItemId = (int) $menuItem->id;

        break;
    }
}

$exercisesRoute = 'index.php?option=com_disciplinecoach'
    . '&view=exercises';

if ($exercisesItemId > 0) {
    $exercisesRoute .= '&Itemid=' . $exercisesItemId;
}

$exercisesBaseUrl = Route::_(
    $exercisesRoute,
    false
);

/**
 * Builds a usable image URL from a Joomla Media Manager value.
 *
 * Supported stored values include:
 * - disciplines/badminton.jpg
 * - images/disciplines/badminton.jpg
 * - images/disciplines/badminton.jpg#joomlaImage://...
 *
 * @param string $storedImage Stored database value.
 *
 * @return string
 */
$getImageUrl = static function (string $storedImage): string {
    $imagePath = trim($storedImage);

    if ($imagePath === '') {
        return '';
    }

    $imagePath = explode('#', $imagePath, 2)[0];
    $imagePath = str_replace('\\', '/', $imagePath);
    $imagePath = ltrim($imagePath, '/');

    if ($imagePath === '') {
        return '';
    }

    if (str_starts_with($imagePath, 'images/')) {
        return Uri::root(true) . '/' . $imagePath;
    }



    return Uri::root(true) . '/images/' . $imagePath;
};
?>

<div class="dc-selection-page">
    <header class="dc-selection-header">
        <h1 class="dc-selection-title">
            <?php echo Text::_('COM_DISCIPLINECOACH_SELECT_DISCIPLINES'); ?>
        </h1>

        <p class="dc-selection-introduction">
            <?php
            echo Text::_(
                'COM_DISCIPLINECOACH_SELECT_DISCIPLINES_INTRODUCTION'
            );
            ?>
        </p>
    </header>

    <?php if (empty($items)) : ?>
    <?php if (!$this->isLoggedIn) : ?>
    <div class="alert alert-info dc-login-message">
        <p>
            <?php
                echo Text::_(
                    'COM_DISCIPLINECOACH_LOGIN_TO_SELECT_DISCIPLINES'
                );
                ?>
        </p>

        <div class="dc-login-actions">
            <a class="btn btn-primary" href="<?php
                    echo htmlspecialchars(
                        $this->loginUrl,
                        ENT_QUOTES,
                        'UTF-8'
                    );
                    ?>">
                <?php echo Text::_('JLOGIN'); ?>
            </a>

            <a class="btn btn-secondary" href="<?php
                    echo htmlspecialchars(
                        $this->registrationUrl,
                        ENT_QUOTES,
                        'UTF-8'
                    );
                    ?>">
                <?php
                    echo Text::_(
                        'COM_DISCIPLINECOACH_CREATE_ACCOUNT'
                    );
                    ?>
            </a>
        </div>
    </div>
    <?php else : ?>
    <div class="alert alert-info">
        <?php
            echo Text::_(
                'COM_DISCIPLINECOACH_NO_APPROVED_DISCIPLINES_AVAILABLE'
            );
            ?>
    </div>

    <div class="dc-discipline-grid">
        <?php foreach ($pendingRequests as $request) : ?>
        <article class="dc-discipline-card dc-request-card dc-request-pending">
            <div class="dc-discipline-image-wrapper">
                <img class="dc-discipline-image" src="<?php
                            echo Uri::root();
                            ?>media/com_disciplinecoach/images/aangevraagd.jpg" alt="<?php
                            echo htmlspecialchars(
                                (string) $request->discipline_name,
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>" loading="lazy">
            </div>

            <div class="dc-discipline-card-footer">
                <div class="dc-request-card-text">
                    <span class="dc-discipline-name">
                        <?php
                                echo htmlspecialchars(
                                    (string) $request->discipline_name,
                                    ENT_QUOTES,
                                    'UTF-8'
                                );
                                ?>
                    </span>

                    <span class="dc-request-status">
                        <?php
                                echo Text::_(
                                    'COM_DISCIPLINECOACH_REQUEST_PENDING'
                                );
                                ?>
                    </span>
                </div>
            </div>
        </article>
        <?php endforeach; ?>

        <a class="dc-discipline-card dc-is-selected dc-request-card" href="<?php
                echo htmlspecialchars(
                    $requestUrl,
                    ENT_QUOTES,
                    'UTF-8'
                );
                ?>">
            <span class="dc-discipline-image-wrapper">
                <img class="dc-discipline-image" src="<?php
                        echo Uri::root();
                        ?>media/com_disciplinecoach/images/aanvragen.jpg" alt="<?php
                        echo htmlspecialchars(
                            Text::_(
                                'COM_DISCIPLINECOACH_REQUEST_DISCIPLINE'
                            ),
                            ENT_QUOTES,
                            'UTF-8'
                        );
                        ?>" loading="lazy">
            </span>

            <span class="dc-discipline-card-footer">
                <span class="dc-discipline-name">
                    <?php
                        echo Text::_(
                            'COM_DISCIPLINECOACH_REQUEST_DISCIPLINE'
                        );
                        ?>
                </span>
            </span>
        </a>
    </div>
    <?php endif; ?>

    <?php elseif (!$this->isLoggedIn) : ?>

    <div class="alert alert-info dc-login-message">
        <p>
            <?php
                echo Text::_(
                    'COM_DISCIPLINECOACH_LOGIN_TO_SELECT_DISCIPLINES'
                );
                ?>
        </p>

        <div class="dc-login-actions">
            <a class="btn btn-primary" href="<?php
                    echo htmlspecialchars(
                        $this->loginUrl,
                        ENT_QUOTES,
                        'UTF-8'
                    );
                    ?>">
                <?php echo Text::_('JLOGIN'); ?>
            </a>

            <a class="btn btn-secondary" href="<?php
                    echo htmlspecialchars(
                        $this->registrationUrl,
                        ENT_QUOTES,
                        'UTF-8'
                    );
                    ?>">
                <?php
                    echo Text::_(
                        'COM_DISCIPLINECOACH_CREATE_ACCOUNT'
                    );
                    ?>
            </a>
        </div>
    </div>

    <div class="dc-discipline-grid">
        <?php foreach ($items as $item) : ?>
        <?php
                $imageUrl = $getImageUrl(
                    (string) ($item->image ?? '')
                );
                ?>

        <article class="dc-discipline-card dc-is-disabled">
            <div class="dc-discipline-image-wrapper">
                <?php if ($imageUrl !== '') : ?>
                <img class="dc-discipline-image" src="<?php
                                echo htmlspecialchars(
                                    $imageUrl,
                                    ENT_QUOTES,
                                    'UTF-8'
                                );
                                ?>" alt="" loading="lazy">
                <?php else : ?>
                <div class="dc-discipline-image-placeholder" aria-hidden="true"></div>
                <?php endif; ?>
            </div>

            <div class="dc-discipline-card-footer">
                <span class="dc-discipline-name">
                    <?php
                            echo htmlspecialchars(
                                (string) $item->title,
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>
                </span>
            </div>
        </article>
        <?php endforeach; ?>
    </div>

    <?php else : ?>
    <?php
        /**
         * Renders one selectable discipline card.
         *
         * The image of an already saved discipline opens the activity
         * choice dialog. The checkbox remains responsible for changing
         * the membership selection.
         *
         * @param object $item Discipline item.
         *
         * @return void
         */
        $renderDisciplineCard = static function ($item) use ($getImageUrl): void {
            $disciplineId    = (int) $item->id;
            $disciplineTitle = (string) $item->title;
            $isSelected      = (int) $item->selected === 1;
            $imageUrl        = $getImageUrl(
                (string) ($item->image ?? '')
            );

            $cardClass = 'dc-discipline-card';
            $cardClass .= $isSelected
                ? ' dc-is-selected'
                : ' dc-is-unselected';
            ?>

    <article class="<?php echo $cardClass; ?>" data-discipline-card data-discipline-id="<?php echo $disciplineId; ?>">
        <?php if ((int) ($item->is_moderator ?? 0) === 1) : ?>
        <span class="dc-moderator-crown" aria-label="<?php
                        echo htmlspecialchars(
                            Text::_('COM_DISCIPLINECOACH_MODERATOR'),
                            ENT_QUOTES,
                            'UTF-8'
                        );
                        ?>" title="<?php
                        echo htmlspecialchars(
                            Text::_('COM_DISCIPLINECOACH_MODERATOR'),
                            ENT_QUOTES,
                            'UTF-8'
                        );
                        ?>">
            👑
        </span>
        <?php endif; ?>

        <?php if ($isSelected) : ?>
        <button type="button" class="dc-discipline-image-wrapper dc-discipline-open" data-discipline-open
            data-discipline-id="<?php echo $disciplineId; ?>" data-discipline-title="<?php
                        echo htmlspecialchars(
                            $disciplineTitle,
                            ENT_QUOTES,
                            'UTF-8'
                        );
                        ?>" data-discipline-image="<?php
                        echo htmlspecialchars(
                            $imageUrl,
                            ENT_QUOTES,
                            'UTF-8'
                        );
                        ?>" data-discipline-moderator="<?php echo (int) ($item->is_moderator ?? 0) === 1 ? '1' : '0'; ?>"
            aria-label="<?php
                        echo htmlspecialchars(
                            Text::sprintf(
                                'COM_DISCIPLINECOACH_OPEN_DISCIPLINE',
                                $disciplineTitle
                            ),
                            ENT_QUOTES,
                            'UTF-8'
                        );
                        ?>">
            <?php if ($imageUrl !== '') : ?>
            <img class="dc-discipline-image" src="<?php
                                echo htmlspecialchars(
                                    $imageUrl,
                                    ENT_QUOTES,
                                    'UTF-8'
                                );
                                ?>" alt="" loading="lazy">
            <?php else : ?>
            <span class="dc-discipline-image-placeholder" aria-hidden="true"></span>
            <?php endif; ?>
        </button>
        <?php else : ?>
        <div class="dc-discipline-image-wrapper">
            <?php if ($imageUrl !== '') : ?>
            <img class="dc-discipline-image" src="<?php
                                echo htmlspecialchars(
                                    $imageUrl,
                                    ENT_QUOTES,
                                    'UTF-8'
                                );
                                ?>" alt="" loading="lazy">
            <?php else : ?>
            <span class="dc-discipline-image-placeholder" aria-hidden="true"></span>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <div class="dc-discipline-card-footer">
            <input type="checkbox" class="dc-discipline-checkbox" id="discipline-<?php echo $disciplineId; ?>"
                name="disciplines[<?php echo $disciplineId; ?>]" value="1" data-discipline-checkbox
                <?php echo $isSelected ? 'checked' : ''; ?>>

            <label class="dc-discipline-name" for="discipline-<?php echo $disciplineId; ?>">
                <?php
                        echo htmlspecialchars(
                            $disciplineTitle,
                            ENT_QUOTES,
                            'UTF-8'
                        );
                        ?>
            </label>
        </div>
    </article>
    <?php
        };
        ?>

    <form id="dc-discipline-selection-form" action="<?php
            echo Route::_(
                'index.php?option=com_disciplinecoach'
                . '&task=memberships.save'
            );
            ?>" method="post">
        <div class="dc-discipline-grid" id="dc-discipline-grid">
            <?php /* 1. Geselecteerde disciplines */ ?>
            <?php foreach ($selectedItems as $item) : ?>
            <?php $renderDisciplineCard($item); ?>
            <?php endforeach; ?>

            <?php /* 2. Aangevraagde disciplines */ ?>
            <?php foreach ($pendingRequests as $request) : ?>
            <article class="dc-discipline-card dc-is-selected dc-request-card">
                <div class="dc-discipline-image-wrapper">
                    <img class="dc-discipline-image" src="<?php
                                echo Uri::root();
                                ?>media/com_disciplinecoach/images/aangevraagd.jpg" alt="<?php
                                echo htmlspecialchars(
                                    (string) $request->discipline_name,
                                    ENT_QUOTES,
                                    'UTF-8'
                                );
                                ?>" loading="lazy">
                </div>

                <div class="dc-discipline-card-footer">
                    <span class="dc-discipline-name">
                        <?php
                                echo htmlspecialchars(
                                    (string) $request->discipline_name,
                                    ENT_QUOTES,
                                    'UTF-8'
                                );
                                ?>
                    </span>
                </div>
            </article>
            <?php endforeach; ?>

            <?php /* 3. Niet-geselecteerde disciplines */ ?>
            <?php foreach ($unselectedItems as $item) : ?>
            <?php $renderDisciplineCard($item); ?>
            <?php endforeach; ?>

            <?php /* 4. Discipline aanvragen */ ?>
            <?php
                $requestUrl = 'index.php?option=com_disciplinecoach&view=request';

                $itemId = Factory::getApplication()
                    ->getInput()
                    ->getInt('Itemid', 0);

                if ($itemId > 0) {
                    $requestUrl .= '&Itemid=' . $itemId;
                }
                ?>

            <a class="dc-discipline-card dc-is-selected dc-request-card" href="<?php echo Route::_($requestUrl); ?>">
                <span class="dc-discipline-image-wrapper">
                    <img class="dc-discipline-image" src="<?php
                            echo Uri::root();
                            ?>media/com_disciplinecoach/images/aanvragen.jpg" alt="<?php
                            echo htmlspecialchars(
                                Text::_(
                                    'COM_DISCIPLINECOACH_REQUEST_DISCIPLINE'
                                ),
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>" loading="lazy">
                </span>

                <span class="dc-discipline-card-footer">
                    <span class="dc-discipline-name">
                        <?php
                            echo Text::_(
                                'COM_DISCIPLINECOACH_REQUEST_DISCIPLINE'
                            );
                            ?>
                    </span>
                </span>
            </a>
        </div>

        <div class="dc-selection-actions">
            <button type="submit" class="btn btn-primary">
                <?php
                    echo Text::_(
                        'COM_DISCIPLINECOACH_SAVE_SELECTION'
                    );
                    ?>
            </button>
        </div>

        <input type="hidden" name="task" value="memberships.save">

        <?php echo HTMLHelper::_('form.token'); ?>
    </form>

    <div class="dc-activity-dialog" id="dc-activity-dialog" data-activity-dialog hidden>
        <div class="dc-activity-dialog-backdrop" data-activity-dialog-close></div>

        <section class="dc-activity-dialog-content" role="dialog" aria-modal="true"
            aria-labelledby="dc-activity-dialog-title" aria-describedby="dc-activity-dialog-description" tabindex="-1">

            <header class="dc-activity-dialog-header">
                <div class="dc-activity-dialog-heading">
                    <div class="dc-activity-dialog-heading-text">
                        <h2 class="dc-activity-dialog-title" id="dc-activity-dialog-title" data-activity-dialog-title>
                        </h2>

                        <p class="dc-activity-dialog-description" id="dc-activity-dialog-description">
                            <?php
                                echo Text::_(
                                    'COM_DISCIPLINECOACH_ACTIVITY_CHOICE_INTRODUCTION'
                                );
                                ?>
                        </p>
                    </div>

                    <div class="dc-activity-dialog-image-wrapper" data-activity-dialog-image-wrapper hidden>
                        <img class="dc-activity-dialog-image" src="" alt="" data-activity-dialog-image>
                    </div>
                </div>
            </header>

            <div class="dc-activity-options">
                <article class="dc-activity-option">
                    <h3 class="dc-activity-option-title">
                        <?php
                            echo Text::_(
                                'COM_DISCIPLINECOACH_WORK_OUT_EXERCISE'
                            );
                            ?>
                    </h3>

                    <p class="dc-activity-option-description">
                        <?php
                            echo Text::_(
                                'COM_DISCIPLINECOACH_WORK_OUT_EXERCISE_DESCRIPTION'
                            );
                            ?>
                    </p>

                    <button type="button" class="btn btn-primary" data-exercise-action data-discipline-id=""
                        data-exercises-url="<?php
                            echo htmlspecialchars(
                                $exercisesBaseUrl,
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>">

                        <?php
                            echo Text::_(
                                'COM_DISCIPLINECOACH_WORK_OUT_EXERCISE'
                            );
                            ?>
                    </button>
                </article>

                <article class="dc-activity-option dc-activity-option-disabled">
                    <h3 class="dc-activity-option-title">
                        <?php
                            echo Text::_(
                                'COM_DISCIPLINECOACH_CREATE_TRAINING_PREPARATION'
                            );
                            ?>
                    </h3>

                    <p class="dc-activity-option-description">
                        <?php
                            echo Text::_(
                                'COM_DISCIPLINECOACH_CREATE_TRAINING_PREPARATION_DESCRIPTION'
                            );
                            ?>
                    </p>

                    <button type="button" class="btn btn-secondary" disabled>
                        <?php
                            echo Text::_(
                                'COM_DISCIPLINECOACH_COMING_SOON'
                            );
                            ?>
                    </button>
                </article>
                <article class="dc-activity-option dc-moderator-option" data-moderator-options hidden>
                    <h3 class="dc-activity-option-title"><?php echo Text::_('COM_DISCIPLINECOACH_MANAGE_TAGS'); ?></h3>
                    <p class="dc-activity-option-description"><?php echo Text::_('COM_DISCIPLINECOACH_MANAGE_TAGS_DESCRIPTION'); ?></p>
                    <a class="btn btn-primary" data-manage-tags-action
                        href="<?php echo htmlspecialchars(Route::_('index.php?option=com_disciplinecoach&view=metadata&layout=tags', false), ENT_QUOTES, 'UTF-8'); ?>">
                        <?php echo Text::_('COM_DISCIPLINECOACH_MANAGE_TAGS'); ?>
                    </a>
                </article>
                <article class="dc-activity-option dc-moderator-option" data-moderator-options hidden>
                    <h3 class="dc-activity-option-title"><?php echo Text::_('COM_DISCIPLINECOACH_MANAGE_MATERIALS'); ?></h3>
                    <p class="dc-activity-option-description"><?php echo Text::_('COM_DISCIPLINECOACH_MANAGE_MATERIALS_DESCRIPTION'); ?></p>
                    <a class="btn btn-primary" data-manage-materials-action
                        href="<?php echo htmlspecialchars(Route::_('index.php?option=com_disciplinecoach&view=metadata&layout=materials', false), ENT_QUOTES, 'UTF-8'); ?>">
                        <?php echo Text::_('COM_DISCIPLINECOACH_MANAGE_MATERIALS'); ?>
                    </a>
                </article>
            </div>

            <footer class="dc-activity-dialog-footer">
                <button type="button" class="btn btn-secondary" data-activity-dialog-close>
                    <?php echo Text::_('JCLOSE'); ?>
                </button>
            </footer>
        </section>
    </div>
    <?php endif; ?>
</div>
