
@extends("staff.layouts.master")
@section('content')
<div class=" bg-color w-100 page-block position-relative">
  <div class="page-block_title">
    <span>
      Profile
    </span>
  </div>

  <div class="page-block_inner">
    <div class="d-flex justify-content-center align-items-center border-gray rounded-4 p-3 flex-wrap justify-content-sm-between">
      <div class="d-flex align-items-center">
        <img 
          src="https://media.istockphoto.com/id/1337144146/vector/default-avatar-profile-icon-vector.jpg?s=612x612&w=0&k=20&c=BIbFwuv7FxTWvh5S3vB6bkT0Qv8Vn8N5Ffseq84ClGI=" 
          style="border-radius: 50%; background:grey; height:80px; width:80px;">
        <div class="d-flex flex-column ps-2">
          <span>{{ $staffData->full_name }}</span>
          <span class="light-text text-s">{{ $staffData->subject->name }} ({{ $staffData->job_role_name }})</span>
        </div>
      </div>
      <button class="border-gray rounded-pill px-3" disabled>
        <span class="text-s light-text">Edit</span>
        <span class="material-symbols-outlined" style="font-size:12px;">
          border_color
          </span>
        </button>
    </div>

    <div class="border-gray rounded-4 my-4 p-3">
      <div class="d-flex justify-content-start mb-3">
        <span class="fw-bold text-m">
          Personal Information
        </span>
      </div>
      <div class="row mb-1">
        <div class="col-12 col-sm-4">
          <div class="d-flex flex-column">
            <span class="text-s color-gray">Email</span>
            <span class="text-m">{{ $userData->email}}</span>
          </div>
        </div>
        <div class="col-12 col-sm-4 mb-2 mb-sm-0">
          <div class="d-flex flex-column">
            <span class="text-s color-gray">Phone</span>
            <span class="text-m">{{ $staffData->mobile_number }}</span>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-12 col-sm-4">
          <div class="d-flex flex-column">
            <span class="text-s color-gray">Gender</span>
            <span class="text-m">{{ $staffData->gender }}</span>
          </div>
        </div>
        <div class="col-12 col-sm-4 mb-2 mb-sm-0">
          <div class="d-flex flex-column">
            <span class="text-s color-gray">Dob</span>
            <span class="text-m">{{ $staffData->dob }}</span>
          </div>
        </div>
      </div>
    </div>

    <div class="border-gray rounded-4 my-4 p-3">
      <div class="d-flex justify-content-start mb-3">
        <span class="fw-bold text-m">
          Address
        </span>
      </div>
      <div class="row mb-1">
        <div class="col-12 col-sm-4 mb-2 mb-sm-0">
          <div class="d-flex flex-column">
            <span class="text-s color-gray">Permanent Address</span>
            <span class="text-m">{{ $staffData->permanent_address }}</span>
          </div>
        </div>
        <div class="col-12 col-sm-4">
          <div class="d-flex flex-column">
            <span class="text-s color-gray">Temporary Address</span>
            <span class="text-m">{{ $staffData->temporary_address }}</span>
          </div>
        </div>
      </div>
    </div>

    <div class="border-gray rounded-4 my-4 p-3">
      <div class="d-flex justify-content-start mb-3">
        <span class="fw-bold text-m">
          Employee Info
        </span>
      </div>
      <div class="row mb-1">
        <div class="col-12 col-sm-4 mb-2 mb-sm-0">
          <div class="d-flex flex-column">
            <span class="text-s color-gray">Employment Type</span>
            <span class="text-m">{{ $staffData->employee_types_name}}</span>
          </div>
        </div>
        <div class="col-12 col-sm-4">
          <div class="d-flex flex-column">
            <span class="text-s color-gray">Job Role</span>
            <span class="text-m">{{ $staffData->job_role_name}}</span>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-12 col-sm-4 mb-2 mb-sm-0">
          <div class="d-flex flex-column">
            <span class="text-s color-gray">Joined Date</span>
            <span class="text-m">{{ $staffData->joined_date }}</span>
          </div>
        </div>
        <div class="col-12 col-sm-4">
          <div class="d-flex flex-column">
            <span class="text-s color-gray">Salary</span>
            <span class="text-m">Rs. {{ $staffData->salary }}</span>
          </div>
        </div>
      </div>
    </div>

    <div class="border-gray rounded-4 my-4 p-3">
      <div class="d-flex justify-content-start mb-3">
        <span class="fw-bold text-m">
          Education
        </span>
      </div>
      <div class="row mb-1">
        <div class="col-12 col-sm-4 mb-2 mb-sm-0">
          <div class="d-flex flex-column">
            <span class="text-s color-gray">Qualifcation</span>
            <span class="text-m">{{ $staffData->qualification}}</span>
          </div>
        </div>
        <div class="col-12 col-sm-4">
          <div class="d-flex flex-column">
            <span class="text-s color-gray">Experiance</span>
            <span class="text-m">{{ $staffData->years_of_experience}} yrs</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
