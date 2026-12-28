<?php

/**
 * 
 * 直接入金記録 画面
 * 
 */
class Controller_Common_Directdeposit extends Controller_Base
{
	public function action_index()
	{
		$data = [];

		$year = Input::get('year', date('Y'));
		$deposits = Model_Directdeposit::get_by_year($year);

		$data['year'] = $year;
		$data['deposits'] = $deposits;
		$data['depositors'] = Model_Expenseslivingmain::PAID_BY_MAP;

		$view = View::forge('common/directdeposit', $data);
		$this->template->content = $view;
		return;
	}
}