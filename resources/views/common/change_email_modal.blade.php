{{-- Email Change Modal --}}
<div class="modal fade" id="changeEmailModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Change Email</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2" id="oldEmailBlock">
          <span class="text-m">Old Email</span>
          <input id="oldEmailInput" class="form-control text-m color-gray" disabled value="{{ $currentUser->email }}"/>
        </div>
        <div class="mb-2" id="newEmailBlock">
          <span class="text-m">New Email</span>
          <input type="email" class="form-control" id="newEmailInput"/>
          <span class="error-text" id="newEmailError"></span>
        </div>
        <div id="codeBlock">
          <span class="text-m">Verification Code</span>
          <input type="number" class="form-control" id="verificationCodeInput" maxlength="6" minlength="6" required/>
          <span class="text-s color-gray">Check your old email for verification code.</span>
          <br>
          <span class="error-text" id="verificationCodeError"></span>
        </div>
        <div id="successBlock">
         <div class="d-flex align-item-center justify-content-center">
           <span class="material-symbols-outlined">
             check_circle
            </span>
            <span class="text-m ps-1">
              Email Successfuly changed.
            </span>
          </div>
          <ul class="mt-3 pt-3 border-top">
            <li class="text-m">Check your new Email to verify your new Email.
            </li>
            <li class="text-m">For more detail please contact admin.
            </li>
          </ul>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" id="nextBtn" class="btn btn-primary ms-2 bg-main">Next</button>
        <button type="button" id="emailSaveBtn" class="btn btn-primary bg-main">Save</button>
      </div>
    </div>
  </div>
</div>
<script src="{{asset('js/common.js')}}"></script>
<script>

  $(document).ready(function () {
    const newEmailBlock         = $('#newEmailBlock');
    const oldEmailBlock         = $('#oldEmailBlock');
    const codeBlock             = $('#codeBlock');
    const successBlock          = $('#successBlock');
    const emailSaveBtn          = $('#emailSaveBtn');
    const nextBtn               = $('#nextBtn');
    const errorText             = $('.error-text');
    const newEmailInput         = $('#newEmailInput');
    const newEmailError         = $('#newEmailError');
    const verificationCodeInput = $('#verificationCodeInput');
    const verificationCodeError = $('#verificationCodeError');

    nextBtn.on('click', onNextButtonClick);
    emailSaveBtn.on('click', onEmailSaveButtonClick);

    resetModal();

    function onNextButtonClick() {
      errorText.text('');
      var emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
      const oldEmailValue = $('#oldEmailInput').val();
      const newEmailValue = newEmailInput.val();

      // font validation for email
      const errorMessage = validateEmail(newEmailValue, oldEmailValue);
      if(errorMessage) {
        newEmailError.text(errorMessage)
        return;
      }

      changeEmail(newEmailValue, oldEmailValue);
     
    }

    function resetModal() {
      nextBtn.show();
      emailSaveBtn.hide();
      newEmailBlock.show();
      codeBlock.hide();
      successBlock.hide();
      newEmailInput.val('');
      errorText.text('');
      verificationCodeInput.val('');
    }

    function changeEmail(newEmailValue, oldEmailValue) {
      console.log('change Email api');
      $.ajax({
      url: `/changeEmail`,
      type: 'POST',
      data: {
        newEmail: newEmailValue,
        oldEmail: oldEmailValue,
        _token: '{{ csrf_token() }}'
      },
      success: function(response) {
        emailSaveBtn.show();
        codeBlock.show();
        newEmailBlock.hide();
        nextBtn.hide();
      },
      error: function(xhr, status, error) {
        if(xhr.status === 429) {
          newEmailError.text(xhr.responseJSON.error)
          return
        }
        console.log(xhr.responseJSON.errors['newEmail'][0]);
        newEmailError.text(xhr.responseJSON.errors['newEmail'][0]);
      }
    });
    }

    function onEmailSaveButtonClick() {
     console.log('code entered'); 
     verificationCodeError.text('');
     verifyVerificationCode();
    }

    function verifyVerificationCode() {
      $.ajax({
      url: `/verifyCode`,
      type: 'POST',
      data: {
        code: verificationCodeInput.val(),
        email: newEmailInput.val(),
        _token: '{{ csrf_token() }}'
      },
      success: function(response, status, xhr) {
        if(xhr.status === 200) {
          successBlock.show();
          emailSaveBtn.hide();
          codeBlock.hide();
          oldEmailBlock.hide();
        }
      },
      error: function(xhr, status, error) {
        console.log(xhr.responseJSON.error);
        if(xhr.status === 500 || xhr.status === 429) {
          verificationCodeError.text(xhr.responseJSON.error)
          return
        } else {
          verificationCodeError.text(xhr.responseJSON.errors['code'][0]);
        }
      }
    });
    }

    // clear input fields of modal when modal is closed
    $('#changeEmailModal').on('hidden.bs.modal', function() {
      console.log('modal closed');
      resetModal();
    });

  });
</script>