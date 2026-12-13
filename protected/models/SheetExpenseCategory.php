<?php

/**
 * @property integer $id
 * @property string $name
 * @property integer $status
 * @property string $created_on
 */
class SheetExpenseCategory extends CActiveRecord
{
	public function tableName()
	{
		return 'sheet_expense_category';
	}

	public function rules()
	{
		return array(
			array('name', 'required'),
			array('status', 'numerical', 'integerOnly'=>true),
			array('name', 'length', 'max'=>100),
			array('created_on', 'safe'),
			array('id, name, status', 'safe', 'on'=>'search'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'name' => 'Name',
			'status' => 'Status',
		);
	}

	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}

	public static function activeList()
	{
		$criteria = new CDbCriteria();
		$criteria->addCondition('status = 1');
		$criteria->order = 'name ASC';
		return self::model()->findAll($criteria);
	}
}
