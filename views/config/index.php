<?php
/**
 * Alt Notification
 * @link https://www.cuzy.app
 * @license https://www.cuzy.app/cuzy-license
 * @author [Marc FARRE](https://marc.fun)
 */

use humhub\components\View;
use humhub\helpers\Html;
use humhub\modules\altNotification\models\Configuration;
use humhub\modules\altNotification\Module;
use humhub\modules\space\widgets\SpacePickerField;
use humhub\widgets\bootstrap\Button;
use humhub\widgets\bootstrap\Link;
use humhub\widgets\ContentCard;
use humhub\widgets\form\ActiveForm;

/**
 * @var $this View
 * @var $model Configuration
 */

$module = Module::getInstance();
?>

<?php ContentCard::begin([
    'title' => $module->getName(),
    'description' => Html::encode($module->getDescription()),
]) ?>
    <div class="alert alert-info" role="alert">
        <p class="mb-0"><?= Yii::t('AltNotificationModule.config', 'This module replaces the "{fieldName}" Notification settings, which is hidden by this module.', [
                'fieldName' => Link::to(Yii::t('NotificationModule.base', 'From these Spaces'))->link(['/notification/admin/defaults']),
            ]) ?></p>
    </div>

    <?php $form = ActiveForm::begin(['acknowledge' => true]); ?>
    <?= $form->field($model, 'notifyForAllSpaces')->checkbox() ?>
    <?= $form->field($model, 'newContentNotifSpaceGuids')->widget(SpacePickerField::class, [
        'maxSelection' => 50,
    ]) ?>

    <?= Button::save()->submit() ?>
    <?php ActiveForm::end(); ?>
<?php ContentCard::end() ?>

<script <?= Html::nonce() ?>>
    $(function () {
        const $notifyForAllSpacesCheckbox = $('#<?= Html::getInputId($model, 'notifyForAllSpaces') ?>');
        // The whole form field (label, picker, hint)
        const $newContentNotifSpaceGuidsField = $('.field-<?= Html::getInputId($model, 'newContentNotifSpaceGuids') ?>');
        const toggleNewContentNotifSpaceGuidsPicker = function () {
            $newContentNotifSpaceGuidsField.toggle(!$notifyForAllSpacesCheckbox.prop('checked'));
        };
        toggleNewContentNotifSpaceGuidsPicker();
        $notifyForAllSpacesCheckbox.on('change', function () {
            toggleNewContentNotifSpaceGuidsPicker();
        });
    })

</script>
