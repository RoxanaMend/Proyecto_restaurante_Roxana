<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Plato $model */

$this->title = $model->idplato;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Platos'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="plato-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Update'), ['update', 'idplato' => $model->idplato], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('app', 'Delete'), ['delete', 'idplato' => $model->idplato], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'idplato',
            'nombre',
            'precio',
            'idcategoria',
            //'Imagen',
             [
               'attribute' => 'Imagen',
                'format' => 'html',
                'value' => function ($model) {
                
                    return $model->Imagen 
                    ? Html::img(Yii::getAlias('@web/') . $model->Imagen, ['style' => 'width:100px; border-radius:8px;'])
                    : '<span style="color:red;">(no image)</span>';
                },
            ],
        ],
    ]) ?>

</div>
