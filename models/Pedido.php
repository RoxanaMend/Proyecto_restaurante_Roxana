<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "pedido".
 *
 * @property int $idpedido
 * @property int|null $idcliente
 * @property int|null $idmesero
 * @property int|null $idplato
 * @property int|null $cantidad
 * @property string|null $fecha
 *
 * @property Cliente $idcliente0
 * @property Mesero $idmesero0
 * @property Plato $idplato0
 */
class Pedido extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pedido';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['idcliente', 'idmesero', 'idplato', 'cantidad', 'fecha'], 'default', 'value' => null],
            [['idcliente', 'idmesero', 'idplato', 'cantidad'], 'integer'],
            [['fecha'], 'safe'],
            [['idcliente'], 'exist', 'skipOnError' => true, 'targetClass' => Cliente::class, 'targetAttribute' => ['idcliente' => 'idcliente']],
            [['idmesero'], 'exist', 'skipOnError' => true, 'targetClass' => Mesero::class, 'targetAttribute' => ['idmesero' => 'idmesero']],
            [['idplato'], 'exist', 'skipOnError' => true, 'targetClass' => Plato::class, 'targetAttribute' => ['idplato' => 'idplato']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idpedido' => Yii::t('app', 'Idpedido'),
            'idcliente' => Yii::t('app', 'Idcliente'),
            'idmesero' => Yii::t('app', 'Idmesero'),
            'idplato' => Yii::t('app', 'Idplato'),
            'cantidad' => Yii::t('app', 'Cantidad'),
            'fecha' => Yii::t('app', 'Fecha'),
        ];
    }

    /**
     * Gets query for [[Idcliente0]].
     *
     * @return \yii\db\ActiveQuery|ClienteQuery
     */
    public function getIdcliente0()
    {
        return $this->hasOne(Cliente::class, ['idcliente' => 'idcliente']);
    }

    /**
     * Gets query for [[Idmesero0]].
     *
     * @return \yii\db\ActiveQuery|MeseroQuery
     */
    public function getIdmesero0()
    {
        return $this->hasOne(Mesero::class, ['idmesero' => 'idmesero']);
    }

    /**
     * Gets query for [[Idplato0]].
     *
     * @return \yii\db\ActiveQuery|PlatoQuery
     */
    public function getIdplato0()
    {
        return $this->hasOne(Plato::class, ['idplato' => 'idplato']);
    }

    /**
     * {@inheritdoc}
     * @return PedidoQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new PedidoQuery(get_called_class());
    }

}
