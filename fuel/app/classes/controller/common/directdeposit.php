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
			'common/directdeposit.js',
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

	/**
	 * 直接入金記録 削除
	 *
	 * @return void
	 */
	public function action_delete()
	{
		// POST以外のリクエストは許可しない
		if (\Input::method() !== 'POST')
		{
			return \Response::forge('Method Not Allowed', 405);
		}

		// CSRFチェック
		if (!\Security::check_token())
		{
			\Session::set_flash('error', '不正なリクエストです。');
			\Response::redirect('common/directdeposit');
		}

		$id = \Input::post('id');
		$year = \Input::post('year', date('Y'));

		// リダイレクト先
		$redirect_url = 'common/directdeposit?year='.(int)$year;

		// 削除対象IDのチェック
		if (!is_scalar($id) || !ctype_digit((string)$id) || (int)$id <= 0)
		{
			\Session::set_flash('error', '削除対象が不正です。');
			\Response::redirect($redirect_url);
		}

		try
		{
			\DB::start_transaction();

			// 削除処理
			Model_Directdeposit::delete_data($id);

			\DB::commit_transaction();

			\Session::set_flash(
				'success',
				'直接入金記録を削除しました。'
			);
		}
		catch (\Exception $e)
		{
			\DB::rollback_transaction();

			\Log::error(
				'直接入金記録削除エラー: '.$e->getMessage()
			);

			\Session::set_flash(
				'error',
				'削除に失敗しました。'
			);
		}

		\Response::redirect($redirect_url);
	}

	/**
	 * 直接入金記録 更新
	 *
	 * @return void
	 */
	public function action_edit()
	{
		// POST以外のリクエストは許可しない
		if (\Input::method() !== 'POST')
		{
			return \Response::forge('Method Not Allowed', 405);
		}

		// CSRFチェック
		if (!\Security::check_token())
		{
			\Session::set_flash('error', '不正なリクエストです。');
			\Response::redirect('common/directdeposit');
		}

		$form = \Input::post();
		$id = \Input::post('id');
		$year = \Input::post('year', date('Y'));

		// リダイレクト先
		$redirect_url = 'common/directdeposit?year='.(int)$year;

		// 編集対象IDのチェック
		if (!is_scalar($id) || !ctype_digit((string)$id) || (int)$id <= 0)
		{
			\Session::set_flash('error', '編集対象が不正です。');
			\Response::redirect($redirect_url);
		}

		// バリデーション
		$validation = $this->get_validation();

		if (!$validation->run())
		{
			\Session::set_flash('error', '入力内容に不備があります。');
			\Response::redirect($redirect_url);
		}

		try
		{
			\DB::start_transaction();

			$params = [
				'deposited_by' => $form['deposited_by'],
				'deposit_date' => $form['deposit_date'],
				'amount' => $form['amount'],
			];

			// 更新処理
			Model_Directdeposit::update_data($id, $params);

			\DB::commit_transaction();

			\Session::set_flash(
				'success',
				'直接入金記録を更新しました。'
			);
		}
		catch (\Exception $e)
		{
			\DB::rollback_transaction();

			\Log::error(
				'直接入金記録更新エラー: '.$e->getMessage()
			);

			\Session::set_flash(
				'error',
				'更新に失敗しました。'
			);
		}

		\Response::redirect($redirect_url);
	}

}