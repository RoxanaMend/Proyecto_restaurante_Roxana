<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Plato $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="plato-form">

     <?php $form = ActiveForm::begin([
    'options' => ['enctype' => 'multipart/form-data']
   ]); ?>

    <?= $form->field($model, 'nombre')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'precio')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'idcategoria')->textInput() ?>

    <?= $form->field($model, 'imageFile')->fileInput()-> label ('Seleccionatr imagen') ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>  

</div>
