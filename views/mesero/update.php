<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Mesero $model */

$this->title = Yii::t('app', 'Update Mesero: {name}', [
    'name' => $model->idmesero,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Meseros'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->idmesero, 'url' => ['view', 'idmesero' => $model->idmesero]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="mesero-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
