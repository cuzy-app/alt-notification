<?php

/**
 * Alt Notification
 * @link https://www.cuzy.app
 * @license https://www.cuzy.app/cuzy-license
 * @author [Marc FARRE](https://marc.fun)
 */

namespace humhub\modules\altNotification;

use humhub\modules\altNotification\assets\HideSpacesPickerAsset;
use humhub\modules\notification\services\NotificationSpaceService;
use humhub\modules\notification\widgets\SettingsPage;
use humhub\modules\space\MemberEvent;
use yii\base\WidgetEvent;

class Events
{
    public static function onSpaceMemberAdded(MemberEvent $event)
    {
        $space = $event->space;
        $user = $event->user;

        if (!$space || !$user) {
            return;
        }

        $module = Module::getInstance();

        // If the Space is in **Module Settings**, auto-add it to their **User Settings**.
        if ($module->configuration->isSpaceSelectedForNewContentNotif($space)) {
            (new NotificationSpaceService())->setSpaceSetting($user, $space, true);
        }
    }

    public static function onNotificationSettingsPageBeforeRun(WidgetEvent $event): void
    {
        /** @var SettingsPage $page */
        $page = $event->sender;

        // The users keep their spaces picker, unless all the spaces are selected by the module
        if ($page->scope === SettingsPage::SCOPE_USER && !Module::getInstance()->configuration->notifyForAllSpaces) {
            return;
        }

        // The spaces picker of the default notification settings is replaced by the module configuration
        HideSpacesPickerAsset::register($page->view);
    }
}
