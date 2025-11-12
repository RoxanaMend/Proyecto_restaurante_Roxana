<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Plato $model */

$this->title = Yii::t('app', 'Create Plato');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Platos'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="plato-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
