<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "mesero".
 *
 * @property int $idmesero
 * @property string|null $nombre
 * @property string|null $turno
 *
 * @property Pedido[] $pedidos
 */
class Mesero extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'mesero';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombre', 'turno'], 'default', 'value' => null],
            [['nombre'], 'string', 'max' => 100],
            [['turno'], 'string', 'max' => 20],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idmesero' => Yii::t('app', 'Idmesero'),
            'nombre' => Yii::t('app', 'Nombre'),
            'turno' => Yii::t('app', 'Turno'),
        ];
    }

    /**
     * Gets query for [[Pedidos]].
     *
     * @return \yii\db\ActiveQuery|PedidoQuery
     */
    public function getPedidos()
    {
        return $this->hasMany(Pedido::class, ['idmesero' => 'idmesero']);
    }

    /**
     * {@inheritdoc}
     * @return MeseroQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new MeseroQuery(get_called_class());
    }

}
