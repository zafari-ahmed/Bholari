<?php

/**
 * @property string $meta_key
 * @property string $meta_value
 */
class SheetExpenseMeta extends CActiveRecord
{
	public function tableName()
	{
		return 'sheet_expense_meta';
	}

	public function primaryKey()
	{
		return 'meta_key';
	}

	public function rules()
	{
		return array(
			array('meta_key', 'required'),
			array('meta_key', 'length', 'max'=>64),
			array('meta_value', 'safe'),
		);
	}

	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}

	public static function getValue($key, $default = null)
	{
		$row = self::model()->findByPk($key);
		return $row ? $row->meta_value : $default;
	}

	public static function setValue($key, $value)
	{
		$row = self::model()->findByPk($key);
		if (!$row) {
			$row = new self();
			$row->meta_key = $key;
		}
		$row->meta_value = (string)$value;
		$row->save(false);
	}

	public static function isImported()
	{
		return self::getValue('import_done') === '1';
	}
}
