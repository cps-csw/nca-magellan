<?php
/* PHP snippets to create the document management table */

function document_table_start_snippet()
{
?>
		<h4>Documents and Images</h4>
		<table class="table">
			<thead>
			<tr>
				<th>View</th>
				<th>Delete</th>
				<th>Title</th>
				<th>Filename</th>
				<th>Date Added</th>
			</tr>
			</thead>
			<tbody class="files">
<?php
}

function document_table_end_snippet()
{
?>

			</tbody>
		</table>
<?php
}

// NOTE WELL: this is purely prototype code! It is not designed for security or long-term 
// maintenance. It should probably all be re-written before anything goes into production.
// TODO: Despite the above, we should still add auditing/history.

function print_document_row($filename, $title, $date_added)
{
	print('<tr>');
	print('<td><a href="document/' . $filename . '" target="blank" class="view-link btn btn-mini btn-info"><i class="icon-file"></i></a></td>');
	print('<td><button class="btn btn-mini btn-danger delete" data-type="DELETE" data-url="fileupload/?file=' . $filename . '"><i class="icon-trash icon-white"></i></button></td>');
	print('<td><input class="document-title" type="text" name="doctitle-'. $filename . '" value="'. $title . '" /></td>');
	print('<td class="filename">' . $filename . '</td>');
	print('<td class="dateadded">' . $date_added . '</td>');
	print('</tr>');
}

/**
 * Prints an HTML/JS snippet for document upload functionality.
 */
function document_table_upload_snippet()
{
?>
				<input id="fileupload" type="file" name="files[]" data-url="fileupload/" multiple>
				<div id="confirm-delete-dialog" class="modal hide">
					<div class="modal-header">
						<h3>Are you sure?</h3>
					</div>
					<div class="modal-body">
						<p>Are you sure you want to delete <em id="confirm-delete-filename">the
							file</em>?</p>
					</div>
					<div class="modal-footer">
						<a href="#" id="confirm-delete-proceed" class="btn btn-danger">Delete</a>
						<a href="#" data-dismiss="modal" class="btn">Close</a>
					</div>
				</div>
				<!-- For IE support -->
				<script src="bootstrap/js/jquery.iframe-transport.js"></script>
				<script src="bootstrap/js/jquery.fileupload.js"></script>
				<script>
					function addPendingRow(data) {
						// Generate the new row using print_document_row() and modify to avoid 
						// repetition. Note that print_document_row() is called upon page generation 
						// and we therefore cannot pass the filename to it.
						var newRow = $('<?php print_document_row('', '', '')?>');
						newRow.find('.view-link').addClass('disabled').removeAttr('href');
						newRow.find('.delete').addClass('disabled').attr('disabled', 'disabled');
						newRow.find('.filename').text(data.files[0].name);
						newRow.find('.document-title').val('New Document').attr('disabled', 'disabled');
						var uploadButton = $('<button class="btn"/>').text('Upload').on('click', function() {
							data.context = $('<p/>').text('Uploading');
							$(this).closest('td').html(data.context);
							data.submit();
						});
						var cancelButton = $('<button class="btn"/>').text('Cancel').on('click', function() {
							$(this).closest('tr').remove();
						});
						newRow.find('.dateadded').html(uploadButton).append(cancelButton);
						$('#docupload').find('tbody').append(newRow);
					}
					/**
					 * Deletes the file associated with the given button.
					 */
					function deleteFile(button)
					{
						$.ajax(button.data()).done(function () {button.closest('tr').remove()});
					}
					/**
					 * Event handler for delete buttons.
					 */
					function handleDelete(e) {
						e.preventDefault();
						var rowButton = $(this);
						// Set the dialog filename.
						$('#confirm-delete-filename').text(rowButton.closest('tr').find('.filename').text());
						$('#confirm-delete-proceed').on('click', function(e) {
							e.preventDefault();
							deleteFile(rowButton);
							// Remove the event handler for next time.
							$(this).off('click');
							$('#confirm-delete-dialog').modal('hide');
						});
						$('#confirm-delete-dialog').modal('show');
					}
					$(document).ready(function () {
						$('#fileupload').fileupload({
							dataType: 'json',
							add: function (e, data) {
								addPendingRow(data);
							},
							done: function (e, data) {
								// Simple function to pad to 2 digits.
								function pad(n) { return n<10 ? '0'+n : n }
								var now = new Date();
								var uploadDate =
									now.getFullYear() + '-' + 
									pad(now.getMonth()+1) + '-' +
									pad(now.getDate());
								data.context.text(uploadDate);
								// Update the row.
								// Note that we only handle 1 file at a time.
								var file = data.result.files[0];
								var row = data.context.closest('tr');
								row.find('.view-link').attr('href', file.url)
									.removeClass('disabled');
								row.find('.filename').text(file.name);
								row.find('.document-title').attr('name', 'doctitle-'+file.name)
									.removeAttr('disabled');
								row.find('.delete').data('url', 'fileupload/?file='+file.name)
									.on('click', handleDelete)
									.removeClass('disabled').removeAttr('disabled');
							},
							fail: function (e, data) {
								data.context.text('Upload failed (' + data.errorThrown + ').');
							}
						});
						$('#fileupload').addClass('fileupload-processing');
					});
					// Hook up delete buttons.
					$('.files').find('.delete').on('click', handleDelete);
				</script>
<?php
}
?>
