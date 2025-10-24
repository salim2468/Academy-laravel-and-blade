{{-- Password Change Modal --}}
<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Change Password</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2">
          <span class="text-m">Old Password</span>
          <input class="form-control text-m color-gray" id="oldPassword" name="oldPassword"/>
          <span id="oldPasswordError" class="text-s error-text"></span>
        </div>
        <div class="mb-2">
          <span class="text-m">New Password</span>
          <span class="text-s color-gray d-block">Enter new password different from old.</span>
          <input type="email" id="newPassword" class="form-control" name="newPassword"/>
          <span id="newPasswordError" class="text-s error-text d-block"></span>
        </div>

        <div>
          <span class="text-m">Confirm New Password</span>
          <input type="text" class="form-control" id="confirmPassword" name="confirmPassword"/>
          <span id="confirmPasswordError" class="text-s error-text"></span>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" id="passwordSaveBtn" class="btn btn-primary bg-main">Save</button>
      </div>
    </div>
  </div>
</div>
<script>
$(document).ready(function() {
  // clear input fields of modal when modal is closed
  $('#changePasswordModal').on('hidden.bs.modal', function() {
    $('#oldPassword').val('');
    $('#newPassword').val('');
    $('#confirmPassword').val('');
    $('.error-text').text('');
  });

  $('#passwordSaveBtn').on('click', function() {
    $('.error-text').text('');
    const oldPassword = $('#oldPassword').val();
    const newPassword = $('#newPassword').val();
    const confirmPassword = $('#confirmPassword').val();
    
    // front validation
    if(validation(oldPassword, newPassword, confirmPassword)) {
      changePassword(oldPassword, newPassword);
    }
  });


  function validation(oldPassword, newPassword, confirmPassword) {
    let isValid = true;

    if (oldPassword == newPassword) {
      $('#newPasswordError').text('Password must must match with old one.');
      isValid = false;
    }
    if (newPassword !== confirmPassword) {
      $('#confirmPasswordError').text("Password didn't match");
      isValid = false;
    }
    if(oldPassword === '' || oldPassword.length === 0) {
      $('#oldPasswordError').text('Required');
      isValid = false;
    }
    if(newPassword === '' || newPassword.length === 0) {
      $('#newPasswordError').text('Required');
      isValid = false;
    }

    if(confirmPassword === '' || confirmPassword.length === 0) {
      $('#confirmPasswordError').text('Required');
      isValid = false;
    }
    return isValid;
  }

  function changePassword(oldPassword, newPassword) {
    $.ajax({
      url: `/changePassword`,
      type: 'POST',
      data: {
        oldPassword: oldPassword,
        newPassword: newPassword,
        _token: '{{ csrf_token() }}'
      },
      success: function(response) {
        $('#changePasswordModal').modal('hide');
      },
      error: function(xhr, status, error) {
        console.error('Error during password change:', error);
        console.log(xhr.responseJSON.errors);

        const err = xhr.responseJSON.errors;
        if(err.oldPassword) {
          $('#oldPasswordError').text(err.oldPassword[0]);
        } 
        if(err.newPassword) {
          $('#newPasswordError').text(err.newPassword[0]);
        }
      }
    });
  }
});
</script>