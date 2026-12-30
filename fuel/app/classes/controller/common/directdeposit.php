<?php

/**
 * 
 * 直接入金記録 画面
 * 
 */
class Controller_Common_Directdeposit extends Controller_Base
{
	private $data = [];

	public function before()
	{
		parent::before();
		$this->template->js = [
		];
		echo \Asset::css('common/directdeposit.css');
	}

	public function action_index()
	{
		// viewに受け渡すデータのセット
		$this->set_data();
		// POSTの場合
		if (\Input::method() === 'POST')
		{
			$form = \Input::post();
			$validation = $this->get_validation();

			// メイン項目のバリデーション
			if (!$validation->run())
			{
				$this->data['errors'] = $validation->error();
				$this->data['form'] = $form;
			}
			else
			{
				try
				{
					\DB::start_transaction();
					$params = [
						'deposited_by' => $form['deposited_by'],
						'deposit_date' => $form['deposit_date'],
						'amount' => $form['amount'],
					];
					Model_Directdeposit::insert_data($params);
					\DB::commit_transaction();
					\Session::set_flash('success', '直接入金記録を登録しました。');
					\Response::redirect('common/directdeposit');
				}
				catch (\Exception $e)
				{
					\DB::rollback_transaction();
					\Log::error('直接入金記録登録エラー: '.$e->getMessage());
					\Session::set_flash('error','登録に失敗しました。');
					$this->data['form'] = $form;
				}
			}
		}
	
		$view = View::forge('common/directdeposit', $this->data);
		$this->template->content = $view;
		return;
	}

	/**
	 * Viewに渡すデータのセット
	 * 
	 * @return void
	 */
	private function set_data()
	{
		// 初期化
		$this->data = ['errors' => [],];

		$year = Input::get('year', date('Y'));
		$deposits = Model_Directdeposit::get_by_year($year);
		$paid_by_list = [
			Model_Expenseslivingmain::PAID_BY_NAOYA => '直也',
			Model_Expenseslivingmain::PAID_BY_MAYU => 'まゆ',
		];

		$this->data['year'] = $year;
		$this->data['deposits'] = $deposits;
		$this->data['depositors'] = $paid_by_list;
	}

	/**
	 * バリデーション
	 */
	private function get_validation()
	{
		$validation = Validation::forge();

		$validation
			->add('deposit_date', '入金日')
			->add_rule('required');
		$validation
			->add('deposited_by', '入金者')
			->add_rule('required');
		$validation
			->add('amount', '金額')
			->add_rule('required');

		return $validation;
	}
}