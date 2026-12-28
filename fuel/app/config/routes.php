<?php
/**
 * Fuel is a fast, lightweight, community driven PHP 5.4+ framework.
 *
 * @package    Fuel
 * @version    1.8.2
 * @author     Fuel Development Team
 * @license    MIT License
 * @copyright  2010 - 2019 Fuel Development Team
 * @link       https://fuelphp.com
 */

return array(

	'_root_' => 'welcome/index',
	'_404_' => 'welcome/404',
	'hello(/:name)?' => array('welcome/hello', 'name' => 'hello'),

	'top' => 'top/index',

	'common/directdeposit'         => 'common/directdeposit/index',           // 新規登録画面

	/* 日常生活出費 */
	'expense/living/create'         => 'expense/living/create/index',           // 新規登録画面
	'expense/living/edit/:id'       => 'expense/living/edit/index/$1',          // 編集画面
	'expense/living/list'           => 'expense/living/list/index',             // 一覧画面
	'expense/living/summary'        => 'expense/living/summary/index',          // 一覧画面
	'expense/living/detailajax/:id' => 'expense/living/detailajax/index/$1',    // 詳細ダイアログ画面（ajax）

	/* 特別支出 */
	'expense/special/category'             => 'expense/special/category/index',      // カテゴリ編集画面
	'expense/special/list'                 => 'expense/special/list/index',          // 一覧画面
	'expense/special/category/get-by-year' => 'expense/special/categoryajax',        // カテゴリ取得（ajax）
	'expense/special/detailajax/:id'       => 'expense/special/detailajax/index/$1', // 詳細ダイアログ画面（ajax）
);
