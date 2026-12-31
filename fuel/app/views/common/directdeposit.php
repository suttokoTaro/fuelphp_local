<!-- 直接入金記録 View -->
<?php
	$total_amount = 0;
	foreach ($deposits as $deposit)
	{
		$total_amount += $deposit['amount'];
	}
	$flash_error = \Session::get_flash('error');
	$flash_success = \Session::get_flash('success');
?>

<h2 class="page-title">直接入金記録</h2>

<?php if ($flash_success): ?>
	<div class="message message-success">
		<?= e($flash_success); ?>
	</div>
<?php endif; ?>
<?php if ($flash_error): ?>
	<div class="message message-error">
		<?= e($flash_error); ?>
	</div>
<?php endif; ?>
<?php if (!empty($errors)): ?>
	<div class="message message-error">
		<div class="message-title">入力内容を確認してください</div>
		<ul>
			<?php foreach ($errors as $error): ?>
				<li><?= e($error); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
<?php endif; ?>


<!-- 登録エリア -->
<form method="post" class="direct-deposit-form">
	<div class="direct-deposit-card">
		<div class="direct-deposit-field">
			<label>入金日</label>
			<input type="date" name="deposit_date" value="<?= date('Y-m-d') ?>">
		</div>
		<div class="direct-deposit-field">
			<label for="year">入金者</label>
			<select name="deposited_by">
				<?php foreach ($depositors as $id => $name): ?>
					<option value="<?= $id ?>"><?= e($name) ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="direct-deposit-field">
			<label>金額</label>
			<div class="amount-input">
				<input type="number" name="amount" min="0">
				<span>円</span>
			</div>
		</div>
		<button type="submit" class="btn-submit">登録</button>
	</div>
</form>

<!-- 一覧エリア -->
<div class="direct-deposit-history">
	<div class="direct-deposit-history-header">
		<div>
			<span class="history-title">入金履歴</span>
			<select name="year" onchange="location.href='?year=' + this.value;">
				<?php for ($y = date('Y'); $y >= 2020; $y--): ?>
					<option value="<?= $y ?>" <?= $year == $y ? 'selected' : '' ?>>
						<?= $y ?>年
					</option>
				<?php endfor; ?>
			</select>
		</div>
		<div class="direct-deposit-total">
			合計
			<strong><?= number_format($total_amount) ?>円</strong>
		</div>
	</div>

	<table class="direct-deposit-table">
		<thead>
			<tr>
				<th>入金日</th>
				<th>入金者</th>
				<th>金額</th>
				<th>操作</th>
			</tr>
		</thead>
		<tbody>
			<?php if (!empty($deposits)): ?>
				<?php foreach ($deposits as $deposit): ?>
					<tr
						data-id="<?= $deposit['id'] ?>"
						data-deposit-date="<?= e(date('Y-m-d', strtotime($deposit['deposit_date']))) ?>"
						data-deposited-by="<?= e($deposit['deposited_by']) ?>"
						data-amount="<?= e($deposit['amount']) ?>"
					>
						<td class="deposit-date"><?= date('Y/m/d', strtotime($deposit['deposit_date'])) ?></td>
						<td class="deposited-by"><?= e($depositors[$deposit['deposited_by']] ?? '') ?></td>
						<td class="amount"><?= number_format($deposit['amount']) ?>円</td>
						<td class="operation">
							<button type="button" class="btn-edit">編集</button>
							<button type="button" class="btn-delete">削除</button>
						</td>
					</tr>
				<?php endforeach; ?>
			<?php else: ?>
				<tr>
					<td colspan="4" class="empty">入金記録はありません</td>
				</tr>
			<?php endif; ?>
		</tbody>
	</table>
</div>

<!-- 削除確認モーダル -->
<dialog id="delete-modal" class="delete-modal">

	<form method="post"
		id="delete-form"
		action="<?= \Uri::create('common/directdeposit/delete') ?>">

		<?= \Form::csrf() ?>

		<input type="hidden" name="id" id="delete-id">
		<input type="hidden" name="year" value="<?= e($year) ?>">

		<div class="delete-modal-header">
			<h3>入金記録の削除</h3>
			<button type="button"
				class="modal-close"
				aria-label="閉じる">×</button>
		</div>

		<div class="delete-modal-body">

			<p>以下の入金記録を削除しますか？</p>

			<div class="delete-target">

				<div class="delete-target-row">
					<span>入金日</span>
					<strong id="delete-date"></strong>
				</div>

				<div class="delete-target-row">
					<span>入金者</span>
					<strong id="delete-deposited-by"></strong>
				</div>

				<div class="delete-target-row">
					<span>金額</span>
					<strong id="delete-amount"></strong>
				</div>

			</div>

			<p class="delete-warning">
				※ 削除した記録は元に戻せません。
			</p>

		</div>

		<div class="delete-modal-footer">
			<button type="button"
				class="btn-modal-cancel"
				autofocus>キャンセル</button>

			<button type="submit"
				class="btn-modal-delete">削除する</button>
		</div>

	</form>

</dialog>

<!-- 編集モーダル -->
<dialog id="edit-modal" class="edit-modal">

	<form method="post"
		id="edit-form"
		action="<?= \Uri::create('common/directdeposit/edit') ?>">

		<?= \Form::csrf() ?>

		<input type="hidden" name="id" id="edit-id">
		<input type="hidden" name="year" value="<?= e($year) ?>">

		<div class="edit-modal-header">
			<h3>入金記録の編集</h3>
			<button type="button"
				class="modal-close"
				aria-label="閉じる">×</button>
		</div>

		<div class="edit-modal-body">

			<p>入金記録の内容を変更してください。</p>

			<div class="edit-modal-field">
				<label for="edit-deposit-date">入金日</label>
				<input type="date"
					name="deposit_date"
					id="edit-deposit-date"
					required>
			</div>

			<div class="edit-modal-field">
				<label for="edit-deposited-by">入金者</label>
				<select name="deposited_by"
					id="edit-deposited-by"
					required>

					<?php foreach ($depositors as $id => $name): ?>
						<option value="<?= e($id) ?>">
							<?= e($name) ?>
						</option>
					<?php endforeach; ?>

				</select>
			</div>

			<div class="edit-modal-field">
				<label for="edit-amount">金額</label>

				<div class="edit-modal-amount">
					<input type="number"
						name="amount"
						id="edit-amount"
						min="0"
						step="1"
						required>
					<span>円</span>
				</div>
			</div>

		</div>

		<div class="edit-modal-footer">

			<button type="button"
				class="btn-modal-cancel">キャンセル</button>

			<button type="submit"
				class="btn-modal-update">更新する</button>

		</div>

	</form>

</dialog>