<?php

/**
 * Alt Notification
 * @link https://www.cuzy.app
 * @license https://www.cuzy.app/cuzy-license
 * @author [Marc FARRE](https://marc.fun)
 */

namespace humhub\modules\altNotification\assets;

use humhub\components\assets\AssetBundle;

/**
 * Hides the spaces picker of the "New Content" notifications in the notification settings page,
 * as the module decides for which spaces the users are notified.
 */
class HideSpacesPickerAsset extends AssetBundle
{
    /**
     * @inheritdoc
     */
    public $sourcePath = '@alt-notification/resources';

    /**
     * @inheritdoc
     */
    public $css = [
        'css/hide-spaces-picker.css',
    ];
}
