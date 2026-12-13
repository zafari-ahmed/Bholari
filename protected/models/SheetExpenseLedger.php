<?php

/**
 * @property integer $id
 * @property string $entry_date
 * @property string $description
 * @property string $ref
 * @property string $debit
 * @property string $credit
 * @property string $balance
 * @property integer $sort_order
 * @property string $source
 * @property integer $daily_batch_id
 * @property integer $created_by
 * @property string $created_on
 */
class SheetExpenseLedger extends CActiveRecord
{
	public function tableName()
	{
		return 'sheet_expense_ledger';
	}

	public function rules()
	{
		return array(
			array('description', 'required'),
			array('sort_order, daily_batch_id, created_by', 'numerical', 'integerOnly'=>true),
			array('debit, credit, balance', 'numerical'),
			array('description', 'length', 'max'=>500),
			array('ref', 'length', 'max'=>100),
			array('source', 'in', 'range'=>array('import','form','daily_post')),
			array('entry_date, created_on', 'safe'),
			array('id, entry_date, description, ref, debit, credit, balance, sort_order, source', 'safe', 'on'=>'search'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'entry_date' => 'Date',
			'description' => 'Description',
			'ref' => 'Ref',
			'debit' => 'Debit',
			'credit' => 'Credit',
			'balance' => 'Bal',
			'sort_order' => 'Order',
			'source' => 'Source',
		);
	}

	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}

	/** Running balance rule matching Excel: bal = prev - debit + credit */
	public static function nextBalance($prevBalance, $debit, $credit)
	{
		return round((float)$prevBalance - (float)$debit + (float)$credit, 2);
	}

	public static function lastRow()
	{
		$criteria = new CDbCriteria();
		$criteria->order = 'sort_order DESC, id DESC';
		$criteria->limit = 1;
		return self::model()->find($criteria);
	}

	public static function nextSortOrder()
	{
		$row = self::lastRow();
		return $row ? ((int)$row->sort_order + 1) : 1;
	}

	public static function currentBalance()
	{
		$row = self::lastRow();
		return $row ? (float)$row->balance : 0.0;
	}
}
