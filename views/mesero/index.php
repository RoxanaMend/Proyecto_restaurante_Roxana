<?php

use app\models\Mesero;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;
/** @var yii\web\View $this */
/** @var app\models\MeseroSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Meseros');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mesero-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Create Mesero'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php Pjax::begin(); ?>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'idmesero',
            'nombre',
            'turno',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Mesero $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'idmesero' => $model->idmesero]);
                 }
            ],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
