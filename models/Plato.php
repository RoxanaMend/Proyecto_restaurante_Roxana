<?php

namespace app\models;

use Yii;
use yii\web\UploadedFile;

/**
 * This is the model class for table "plato".
 *
 * @property int $idplato
 * @property string|null $nombre
 * @property float|null $precio
 * @property int|null $idcategoria
 * @property string|null $Imagen
 *
 * @property Categoria $idcategoria0
 * @property Pedido[] $pedidos
 */
class Plato extends \yii\db\ActiveRecord
{ 
     public $imageFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'plato';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombre', 'precio', 'idcategoria', 'Imagen'], 'default', 'value' => null],
            [['precio'], 'number'],
            [['idcategoria'], 'integer'],
            [['nombre'], 'string', 'max' => 100],
            [['Imagen'], 'string', 'max' => 255],
            [['idcategoria'], 'exist', 'skipOnError' => true, 'targetClass' => Categoria::class, 'targetAttribute' => ['idcategoria' => 'idcategoria']],
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idplato' => Yii::t('app', 'Idplato'),
            'nombre' => Yii::t('app', 'Nombre'),
            'precio' => Yii::t('app', 'Precio'),
            'idcategoria' => Yii::t('app', 'Idcategoria'),
            'Imagen' => Yii::t('app', 'Imagen'),
        ];
    }

    public function upload()
{
    if ($this->validate()) {
        // Guardar primero si es un nuevo registro (para obtener id)
        if ($this->isNewRecord) {
            if (!$this->save(false)) {
                return false;
            }
        }

        if ($this->imageFile instanceof \yii\web\UploadedFile) {
            // Nombre único del archivo
            $filename = $this->idplato . '_platos_' . date('Ymd_His') . '.' . $this->imageFile->extension;

            // Ruta completa donde se guardará (carpeta: imagen)
            $path = Yii::getAlias('@webroot/imagen/') . $filename;

            // Crear carpeta si no existe
            if (!file_exists(dirname($path))) {
                mkdir(dirname($path), 0777, true);
            }

            // Guardar el archivo físico
            if ($this->imageFile->saveAs($path)) {
                // Eliminar imagen anterior si existe y es diferente
                if ($this->Imagen && $this->Imagen !== 'imagen/' . $filename) {
                    $this->deleteImagen();
                }

                // Guardar ruta en la base de datos
                $this->Imagen = 'imagen/' . $filename;
            }
        }

        // Guardar los cambios en la base de datos
        return $this->save(false);
    }

    return false;
}
public function deleteImagen()
{
    $file = Yii::getAlias('@webroot/') . $this->Imagen;
    if (file_exists($file)) {
        unlink($file);
    }
}






    /**
     * Gets query for [[Idcategoria0]].
     *
     * @return \yii\db\ActiveQuery|CategoriaQuery
     */
    public function getIdcategoria0()
    {
        return $this->hasOne(Categoria::class, ['idcategoria' => 'idcategoria']);
    }

    /**
     * Gets query for [[Pedidos]].
     *
     * @return \yii\db\ActiveQuery|PedidoQuery
     */
    public function getPedidos()
    {
        return $this->hasMany(Pedido::class, ['idplato' => 'idplato']);
    }

    /**
     * {@inheritdoc}
     * @return PlatoQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new PlatoQuery(get_called_class());
    }

}
