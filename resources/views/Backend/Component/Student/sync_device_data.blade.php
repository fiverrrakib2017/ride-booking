<button type="button" name="submit_btn_sync" class="btn btn-primary">
    <i class="fas fa-sync"></i>&nbsp; Sync Device Data
</button>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
      $("button[name='submit_btn_sync']").on('click', function(e) {
                e.preventDefault();
          var submitBtn = $('button[name="submit_btn_sync"]');
                var originalBtnText = submitBtn.html();
                submitBtn.html(
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="visually-hidden">Loading...</span>'
                    );
                submitBtn.prop('disabled', true);
        $.ajax({
            url: "{{ route('run.schedule') }}",
            type: "GET",
            success: function (response) {
                toastr.success(response.message);
            },
            error: function () {
                toastr.error("Something went wrong!");
                submitBtn.html(originalBtnText);
                submitBtn.prop('disabled', false);
            },
            complete: function() {
                submitBtn.html(originalBtnText);
                submitBtn.prop('disabled', false);
            }
        });
    });
</script>
