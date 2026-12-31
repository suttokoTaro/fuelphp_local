$(function () {

	const deleteModal = $('#delete-modal')[0];
	const editModal = $('#edit-modal')[0];


	/* ========================================
	   削除確認モーダル 表示
	======================================== */

	$('.direct-deposit-table').on('click', '.btn-delete', function () {

		const $row = $(this).closest('tr');

		// 削除対象ID
		$('#delete-id').val($row.attr('data-id'));

		// 削除対象情報
		$('#delete-date').text(
			$row.find('.deposit-date').text().trim()
		);

		$('#delete-deposited-by').text(
			$row.find('.deposited-by').text().trim()
		);

		$('#delete-amount').text(
			$row.find('.amount').text().trim()
		);

		deleteModal.showModal();
	});


	/* ========================================
	   編集モーダル 表示
	======================================== */

	$('.direct-deposit-table').on('click', '.btn-edit', function () {

		const $row = $(this).closest('tr');

		// 編集対象ID
		$('#edit-id').val(
			$row.attr('data-id')
		);

		// 現在の登録内容を設定
		$('#edit-deposit-date').val(
			$row.attr('data-deposit-date')
		);

		$('#edit-deposited-by').val(
			$row.attr('data-deposited-by')
		);

		$('#edit-amount').val(
			$row.attr('data-amount')
		);

		editModal.showModal();
	});


	/* ========================================
	   モーダル 閉じる（共通）
	======================================== */

	$('.btn-modal-cancel, .modal-close').on('click', function () {

		const modal = $(this).closest('dialog')[0];

		if (modal) {
			modal.close();
		}
	});


	/* ========================================
	   二重送信防止（共通）
	======================================== */

	$('#delete-form, #edit-form').on('submit', function (event) {

		const $form = $(this);

		if ($form.data('submitting')) {
			event.preventDefault();
			return;
		}

		$form.data('submitting', true);

		const message = this.id === 'delete-form'
			? '削除中...'
			: '更新中...';

		$form.find('button[type="submit"]')
			.prop('disabled', true)
			.text(message);
	});

});