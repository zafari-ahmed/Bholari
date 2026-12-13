<?php

/**
 * @property integer $id
 * @property integer $category_id
 * @property string $entry_date
 * @property string $label
 * @property string $amount
 * @property string $status
 * @property integer $ledger_id
 * @property integer $created_by
 * @property string $created_on
 */
class SheetExpenseDaily extends CActiveRecord
{
	public function tableName()
	{
		return 'sheet_expense_daily';
	}

	public function rules()
	{
		return array(
			array('category_id, amount', 'required'),
			array('category_id, ledger_id, created_by', 'numerical', 'integerOnly'=>true),
			array('amount', 'numerical'),
			array('label', 'length', 'max'=>255),
			array('status', 'in', 'range'=>array('open','posted','imported')),
			array('entry_date, created_on, label', 'safe'),
			array('id, category_id, entry_date, label, amount, status, ledger_id', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'category' => array(self::BELONGS_TO, 'SheetExpenseCategory', 'category_id'),
			'ledger' => array(self::BELONGS_TO, 'SheetExpenseLedger', 'ledger_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'category_id' => 'Category',
			'entry_date' => 'Date',
			'label' => 'Label',
			'amount' => 'Amount',
			'status' => 'Status',
			'ledger_id' => 'Ledger',
		);
	}

	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
}
