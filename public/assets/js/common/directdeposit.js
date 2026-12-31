$(function () {

	const modal = $('#delete-modal')[0];

	/* ========================================
	   削除確認モーダル 表示
	======================================== */

	$('.direct-deposit-table').on('click', '.btn-delete', function () {

		const $row = $(this).closest('tr');

		// 削除対象IDの設定
		$('#delete-id').val($row.attr('data-id'));

		// 削除対象情報の設定
		$('#delete-date').text(
			$row.find('.deposit-date').text().trim()
		);

		$('#delete-deposited-by').text(
			$row.find('.deposited-by').text().trim()
		);

		$('#delete-amount').text(
			$row.find('.amount').text().trim()
		);

		// モーダル表示
		modal.showModal();
	});


	/* ========================================
	   削除確認モーダル 閉じる
	======================================== */

	$('.btn-modal-cancel, .modal-close').on('click', function () {
		modal.close();
	});


	/* ========================================
	   削除処理（二重送信防止）
	======================================== */

	let isSubmitting = false;

	$('#delete-form').on('submit', function (event) {

		if (isSubmitting) {
			event.preventDefault();
			return;
		}

		isSubmitting = true;

		$(this).find('.btn-modal-delete')
			.prop('disabled', true)
			.text('削除中...');
	});

});