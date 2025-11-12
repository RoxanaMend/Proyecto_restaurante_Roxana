<?php

namespace app\controllers;

use app\models\Mesero;
use app\models\MeseroSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * MeseroController implements the CRUD actions for Mesero model.
 */
class MeseroController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Mesero models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new MeseroSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Mesero model.
     * @param int $idmesero Idmesero
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($idmesero)
    {
        return $this->render('view', [
            'model' => $this->findModel($idmesero),
        ]);
    }

    /**
     * Creates a new Mesero model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Mesero();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'idmesero' => $model->idmesero]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Mesero model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $idmesero Idmesero
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($idmesero)
    {
        $model = $this->findModel($idmesero);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'idmesero' => $model->idmesero]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Mesero model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $idmesero Idmesero
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($idmesero)
    {
        $this->findModel($idmesero)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Mesero model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $idmesero Idmesero
     * @return Mesero the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($idmesero)
    {
        if (($model = Mesero::findOne(['idmesero' => $idmesero])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
