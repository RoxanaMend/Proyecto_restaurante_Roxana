<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Mesero $model */

$this->title = Yii::t('app', 'Create Mesero');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Meseros'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mesero-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
