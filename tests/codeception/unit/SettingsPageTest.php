<?php

/**
 * Alt Notification
 * @author [Marc FARRE](https://marc.fun)
 */

namespace tests\codeception\unit\modules\altNotification;

use humhub\modules\altNotification\assets\HideSpacesPickerAsset;
use humhub\modules\altNotification\Events;
use humhub\modules\altNotification\Module;
use humhub\modules\notification\widgets\SettingsPage;
use tests\codeception\_support\HumHubDbTestCase;
use Yii;
use yii\base\WidgetEvent;

/**
 * The spaces picker of the "New Content" notifications is hidden in the notification settings page (HumHub 1.20 island)
 */
class SettingsPageTest extends HumHubDbTestCase
{
    private function isPickerHiddenOn(string $scope): bool
    {
        $view = Yii::$app->view;
        unset($view->assetBundles[HideSpacesPickerAsset::class]);

        // The handler of SettingsPage::EVENT_BEFORE_RUN, without rendering the island (whose props load the notification
        // classes of every installed module)
        Events::onNotificationSettingsPageBeforeRun(new WidgetEvent(['sender' => new SettingsPage(['scope' => $scope, 'view' => $view])]));

        return isset($view->assetBundles[HideSpacesPickerAsset::class]);
    }

    public function testPickerAlwaysHiddenInTheDefaultSettings(): void
    {
        $this->becomeUser('Admin');
        Module::getInstance()->getConfiguration()->notifyForAllSpaces = false;

        $this->assertTrue($this->isPickerHiddenOn(SettingsPage::SCOPE_GLOBAL));
    }

    public function testPickerHiddenInTheUserSettingsOnlyWhenAllSpacesAreSelected(): void
    {
        $this->becomeUser('User2');
        $configuration = Module::getInstance()->getConfiguration();

        $configuration->notifyForAllSpaces = false;
        $this->assertFalse($this->isPickerHiddenOn(SettingsPage::SCOPE_USER));

        $configuration->notifyForAllSpaces = true;
        $this->assertTrue($this->isPickerHiddenOn(SettingsPage::SCOPE_USER));
    }
}
