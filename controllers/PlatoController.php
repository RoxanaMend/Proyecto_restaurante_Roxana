<?php

namespace app\controllers;
use Yii;
use app\models\Plato;
use app\models\PlatoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
/**
 * PlatoController implements the CRUD actions for Plato model.
 */
class PlatoController extends Controller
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
     * Lists all Plato models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new PlatoSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Plato model.
     * @param int $idplato Idplato
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($idplato)
    {
        return $this->render('view', [
            'model' => $this->findModel($idplato),
        ]);
    }

    /**
     * Creates a new Plato model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Plato();
        $message = '';

        if($this->request->isPost){
        $transaction = Yii::$app->db->beginTransaction();
        try{
            if($model->load($this->request->post())){
                $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
                if($model->save() && (!$model->imageFile || $model->upload())){
                    $transaction->commit();
                    return $this->redirect(['view', 'idplato' => $model->idplato]);
                }else{
                    $message = 'Error al guardar  el plato ';
                    $transaction->rollBack();
                }
            }
        }catch(\Exception $e){
            $transaction->rollBack();
            $message = 'Error al guardar  el plato';
        }
     }else{
        $model->loadDefaultValues();
     }

      return $this->render('create', [
        'model' => $model,
        'message' => $message,
      ]);
    }

    /**
     * Updates an existing Plato model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $idplato Idplato
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($idplato)
    {
        $model = $this->findModel($idplato);
        $message = '';
    
      if($this->request->isPost && $model->load($this->request->post())){
        $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
        
        if($model->save() && (!$model->imageFile || $model->upload())){
            return $this->redirect(['view', 'idplato' => $model->idplato]);
        }else{
            $message = 'Error al guardar  el plato';
        }
      }

        return $this->render('update', [
            'model' => $model,
            'message' => $message,
        ]);
    }

    /**
     * Deletes an existing Plato model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $idplato Idplato
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($idplato)
    {
        $this->findModel($idplato)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Plato model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $idplato Idplato
     * @return Plato the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($idplato)
    {
        if (($model = Plato::findOne(['idplato' => $idplato])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
