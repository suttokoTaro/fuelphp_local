<?php

/**
 * 
 * 直接入金テーブル
 * 
 */
class Model_Directdeposit extends \Orm\Model
{
	protected static $_table_name = 'direct_deposit';

	public static function get_by_year($year)
	{
		$sql = 'SELECT *'.PHP_EOL;
		$sql .= 'FROM '.self::table().PHP_EOL;
		$sql .= 'WHERE YEAR(deposit_date) = :year'.PHP_EOL;
		$sql .= '	AND deleted_at IS NULL'.PHP_EOL;
		$sql .= 'ORDER BY deposit_date ASC, id ASC'.PHP_EOL;
		$params = ['year' => $year,];
		return DB::query($sql)->parameters($params)->execute()->as_array();
	}

	public static function insert_data($datas)
	{
		$sql = 'INSERT INTO '.self::table().' ('.PHP_EOL;
		$sql .= '	deposited_by,'.PHP_EOL;
		$sql .= '	deposit_date,'.PHP_EOL;
		$sql .= '	amount,'.PHP_EOL;
		$sql .= '	created_at,'.PHP_EOL;
		$sql .= '	updated_at'.PHP_EOL;
		$sql .= ') VALUES ('.PHP_EOL;
		$sql .= '	:deposited_by,'.PHP_EOL;
		$sql .= '	:deposit_date,'.PHP_EOL;
		$sql .= '	:amount,'.PHP_EOL;
		$sql .= '	NOW(),'.PHP_EOL;
		$sql .= '	NOW()'.PHP_EOL;
		$sql .= ')';
		
		$params = [
			'deposited_by' => $datas['deposited_by'],
			'deposit_date' => $datas['deposit_date'],
			'amount' => $datas['amount'],
		];
		DB::query($sql)->parameters($params)->execute();
	}

	/**
	 * 直接入金記録 削除
	 *
	 * @param int $id 直接入金記録ID
	 */
	public static function delete_data($id)
	{
		$sql = 'DELETE FROM '.self::table().PHP_EOL;
		$sql .= 'WHERE id = :id'.PHP_EOL;

		$params = [
			'id' => $id,
		];
		DB::query($sql)->parameters($params)->execute();
	}

	/**
	 * 直接入金記録 更新
	 *
	 * @param int $id 直接入金記録ID
	 * @param array $params 更新データ
	 */
	public static function update_data($id, $params)
	{
		$sql = 'UPDATE '.self::table().PHP_EOL;
		$sql .= 'SET '.PHP_EOL;
		$sql .= '	deposited_by = :deposited_by, '.PHP_EOL;
		$sql .= '	deposit_date = :deposit_date, '.PHP_EOL;
		$sql .= '	amount = :amount, '.PHP_EOL;
		$sql .= '	updated_at = NOW() '.PHP_EOL;
		$sql .= 'WHERE id = :id'.PHP_EOL;

		$params = [
			'id' => $id,
			'deposited_by' => $params['deposited_by'],
			'deposit_date' => $params['deposit_date'],
			'amount' => $params['amount'],
		];
		DB::query($sql)->parameters($params)->execute();
	}
}