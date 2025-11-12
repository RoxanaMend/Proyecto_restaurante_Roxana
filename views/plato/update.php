<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Plato $model */

$this->title = Yii::t('app', 'Update Plato: {name}', [
    'name' => $model->idplato,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Platos'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->idplato, 'url' => ['view', 'idplato' => $model->idplato]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="plato-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
