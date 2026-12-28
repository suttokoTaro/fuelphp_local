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
}