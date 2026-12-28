<?php
$total_amount = 0;

foreach ($deposits as $deposit) {
	$total_amount += $deposit['amount'];
}
?>

<div class="direct-deposit-container">

	<h2 class="direct-deposit-page-title">
		直接入金記録
	</h2>

	<!-- 登録エリア -->
	<div class="direct-deposit-card">

		<div class="direct-deposit-card-title">
			入金登録
		</div>

		<form method="post">

			<div class="direct-deposit-form">

				<div class="direct-deposit-field">
					<label>入金者</label>

					<select name="depositor_id">
						<?php foreach ($depositors as $id => $name): ?>
							<option value="<?= $id ?>">
								<?= e($name) ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="direct-deposit-field">
					<label>入金日</label>

					<input
						type="date"
						name="deposit_date"
						value="<?= date('Y-m-d') ?>"
					>
				</div>

				<div class="direct-deposit-field">
					<label>金額</label>

					<div class="amount-input">
						<input
							type="number"
							name="amount"
							min="0"
						>
						<span>円</span>
					</div>
				</div>

				<div class="direct-deposit-submit">
					<button type="submit">
						登録する
					</button>
				</div>

			</div>

		</form>

	</div>


	<!-- 一覧エリア -->
	<div class="direct-deposit-history">

		<div class="direct-deposit-history-header">

			<div>
				<span class="history-title">
					入金履歴
				</span>

				<select
					name="year"
					onchange="location.href='?year=' + this.value;"
				>
					<?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
						<option
							value="<?= $y ?>"
							<?= $year == $y ? 'selected' : '' ?>
						>
							<?= $y ?>年
						</option>
					<?php endfor; ?>
				</select>
			</div>

			<div class="direct-deposit-total">
				合計
				<strong>
					<?= number_format($total_amount) ?>円
				</strong>
			</div>

		</div>


		<table class="direct-deposit-table">

			<thead>
				<tr>
					<th>入金者</th>
					<th>入金日</th>
					<th>金額</th>
					<th>操作</th>
				</tr>
			</thead>

			<tbody>

				<?php if (!empty($deposits)): ?>

					<?php foreach ($deposits as $deposit): ?>

						<tr>

							<td>
								<?= e($depositors[$deposit['depositor_id']] ?? '') ?>
							</td>

							<td>
								<?= date(
									'Y/m/d',
									strtotime($deposit['deposit_date'])
								) ?>
							</td>

							<td>
								<?= number_format($deposit['amount']) ?>円
							</td>

							<td class="operation">

								<button
									type="button"
									class="edit-button"
								>
									編集
								</button>

								<button
									type="button"
									class="delete-button"
								>
									削除
								</button>

							</td>

						</tr>

					<?php endforeach; ?>

				<?php else: ?>

					<tr>
						<td colspan="4" class="empty">
							入金記録はありません
						</td>
					</tr>

				<?php endif; ?>

			</tbody>

		</table>

	</div>

</div>