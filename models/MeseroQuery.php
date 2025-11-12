<?php

namespace app\models;

/**
 * This is the ActiveQuery class for [[Mesero]].
 *
 * @see Mesero
 */
class MeseroQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return Mesero[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return Mesero|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
