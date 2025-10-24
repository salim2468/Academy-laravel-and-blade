
@extends("student.layouts.master")
@section('content')
<div class=" bg-color w-100 page-block">
  <div class="page-block_title">
    <span>Account</span>
  </div>

  <div class="page-block_inner ">
    <div class="mb-3 d-flex justify-content-between align-items-center pb-4 border-bottom">
      <div class="d-flex flex-column">
        <label class="text-l mb-2">Email</label>
        <span class="text-s color-gray">The Email Address Associated with your account</span>
      </div>
      <div class="d-flex align-items-center">
        <div class="d-flex flex-column mx-1">
          <span class="text-m mb-1">{{ $currentUser->email }}</span>
          @if($currentUser->is_email_verified )
          <span class="text-s color-done">
            Verified
          </span>
          @else 
          <span class="text-s color-pending">
            Unverified
          </span>
          @endif
        </div>
        <button class="border-gray rounded-pill px-3 mx-1" data-bs-toggle="modal" data-bs-target="#changeEmailModal">
          <span class="text-s light-text">Edit</span>
          <span class="material-symbols-outlined" style="font-size:12px;">
            border_color
          </span>
        </button>
      </div>
    </div>

    <div class="mb-3 d-flex justify-content-between align-items-center" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
      <div class="d-flex flex-column">
        <label class="text-l mb-2">
          Password
        </label>
        <span class="text-s color-gray">Set unique password to protect your account</span>
      </div>
        <div class="col-auto">
          <button type="submit" class="border-gray rounded-pill text-s px-3 py-2">Change Password</button>
        </div>
    </div>

    {{-- Email Change Modal --}}
    @include('common.change_email_modal')

    {{-- Password Change Modal --}}
    @include('common.change_password_modal')

  </div>
</div>
@endsection
