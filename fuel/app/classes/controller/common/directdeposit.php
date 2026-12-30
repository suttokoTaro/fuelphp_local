<?php

/**
 * 
 * 直接入金記録 画面
 * 
 */
class Controller_Common_Directdeposit extends Controller_Base
{
	public function before()
	{
		parent::before();
		$this->template->js = [
		];
		echo \Asset::css('common/directdeposit.css');
	}

	public function action_index()
	{
		$data = [];

		$year = Input::get('year', date('Y'));
		$deposits = Model_Directdeposit::get_by_year($year);
		$paid_by_list = [
			Model_Expenseslivingmain::PAID_BY_NAOYA => '直也',
			Model_Expenseslivingmain::PAID_BY_MAYU => 'まゆ',
		];

		$data['year'] = $year;
		$data['deposits'] = $deposits;
		$data['depositors'] = $paid_by_list;

		$view = View::forge('common/directdeposit', $data);
		$this->template->content = $view;
		return;
	}
}