<?php

use app\models\Plato;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\PlatoSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Platos');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="plato-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Create Plato'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            //'idplato',
            'nombre',
            'precio',
            'idcategoria',
            //'Imagen',
            [
               'attribute' => 'Imagen',
                'format' => 'html',
                'value' => function ($model) {
                
                    return $model->Imagen 
                    ? Html::img(Yii::getAlias('@web/') . $model->Imagen, ['style' => 'width:100px; border-radius:50px;'])
                    : '<span style="color:red;">(no image)</span>';
                },
             ],
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Plato $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'idplato' => $model->idplato]);
                 }
            ],
        ],
    ]); ?>
 

</div>
