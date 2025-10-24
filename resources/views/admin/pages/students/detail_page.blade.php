
@extends("admin.layouts.master")
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
@section('content')
<style>
  .profile-image{
    background: 	#808080;
    width: 8rem;
    height: 8rem;
    border-radius: 50% 
  }
  .profile-image img {
    object-fit: cover;
  }
  @keyframes fadeIn {  
   from {  
       opacity:0;  
   }  
   to {  
       opacity:1;  
   }  
  }

  .setting-icon{
    background:#c4c2c2;
    border-radius:50%; 
    width:30px; 
    height:30px;
    display:flex; 
    align-items:center;
    justify-content:center;
    margin:2px;
    cursor: pointer;
  }
  .setting-sub-icon{
    background:#c4c2c2;
      border-radius:50%; 
      width:30px;
      height:30px;
      display:flex;
      align-items:center;
      justify-content:center;
      margin:2px;
      display:none;
      animation: fadeIn 500ms ease-in; 
      cursor: pointer;

  }
  .setting-sub-icon:hover{
    background: grey;
    color: #EEEEEE
  }
  
</style>

<div class="container">
   <div>
      <ul class="nav nav-tabs">
         <li class="nav-item">
            <a href="#section1" class="nav-link c-black d-flex active"> 
                  <span class="material-symbols-outlined me-2">
                     description
                  </span>
                  Documents
            </a>
         </li>
         <li class="nav-item">
            <a href="#section2" class="nav-link c-black d-flex"> 
                  <span class="material-symbols-outlined me-2">
                     pin
                  </span>
                  Attendance
            </a>
         </li>
         <li class="nav-item">
            <a href="#section3" class="nav-link c-black d-flex"> 
                  <span class="material-symbols-outlined me-2">
                     draft
                  </span>
                  Marks
            </a>
         </li>
      </ul>
   </div>
   <div class="page-block">
      <h5 class="page-block_title">Detail Page</h5>
      @if(session('imageSucessMsg'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
         {{ session('imageSucessMsg') }}
         <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
      @endif
   <div class="page-block_inner">
      <div class=" margin-t4 position-relative" style="background:white;">
      <form 
         class="position-relative d-flex align-items-center"
         style="top:-2rem; left:10px"
         enctype="multipart/form-data"
         method="POST" 
         action="{{route('user.updateProfileImage',['id'=>$student->user->id])}}">
         @method('PUT')
         @csrf
         <div 
            class="profile-image" 
            id="img-preview">
            @if($student->user->profile_path)
            <img 
               src="{{ asset($student->user->profile_path) }}" 
               style="width:8rem; height:8rem;" 
               class="profile-image" 
               style="background-radius:40% "/>
            @endif
         </div>
         <input type="file" id="myFile" name="image" hidden >
         @error('image')
         <div class="error-text">{{ $message }}</div>
         @enderror
         <button class="btn btn-primary mx-auto mt-1" id="updateProfilePicButton" style="display:none">Save</button>
         <div class="d-flex flex-column ms-3"> 
            <div class="d-flex align-items-center">
               <span class="text-xl fw-bold me-2">{{ $student->fullName }}</span>
               <div class="c-tooltip">
                  @if($student->user->is_email_verified)
                  <span class="material-symbols-outlined color-done">
                     check_circle
                  </span>
                  <span class="c-tooltip-text">Email verified</span>
                  @else
                  <span class="material-symbols-outlined color-pending">
                     unpublished
                  </span>
                  <span class="c-tooltip-text">Email not verified</span>
                  @endif
               </div>
            </div>
            </span>
               <span class="text-s">
               {{ $student->user->email }} 
            </span>
         </div>
      </form>

      <div class="d-flex position-absolute top-0 end-0 m-1">
         <div id="setting" class="setting-icon">
            <span id="iconSwitch"  class="material-symbols-outlined">
            settings
            </span>
         </div>
         <div id="settingOption" class="setting-sub-icon">
            {{-- id="myFile"  for="myFile" to open select image on click on lable i.e camera icon--}}
            {{-- <input type="file" id="myFile" name="image" hidden > --}}
            <label for="myFile" class="material-symbols-outlined">
            camera
            </label>
         </div>
         <div id="settingOption" class="setting-sub-icon">
            <a href="{{route('student.edit', $student->id)}}" >
            <span class="material-symbols-outlined">
            edit
            </span>
            </a>
         </div>
         <div id="settingOption" class="setting-sub-icon">
            <span class="material-symbols-outlined" data-bs-toggle="modal" data-bs-target="#exampleModal">
            delete
            </span>
         </div>
      </div>
      </div>
      {{-- detail section --}}
      <div class="" >
         <div class="title-section">
            Course
         </div>
         <div class="d-flex">
            <div class="d-flex align-items-center m-4">
               <span class="material-symbols-outlined">
                  person
               </span>
               <div class="d-flex flex-column ms-2 ps-2 border-start">
                  <span class="text-s">Faculty</span>
                  <span class="text-l">{{$student->faculty}}</span>
               </div>
            </div>
            <div class="d-flex align-items-center m-4">
               <span class="material-symbols-outlined">
                  category
                  </span>
               <div class="d-flex flex-column ms-2 ps-2 border-start">
                  <span class="text-s">Shift</span>
                  <span class="text-l">{{$student->shift}}</span>
               </div>
            </div>
            <div class="d-flex align-items-center m-4">
               <span class="material-symbols-outlined">
                  calendar_today
                  </span>
               <div class="d-flex flex-column ms-2 ps-2 border-start">
                  <span class="text-s">Batch</span>
                  <span class="text-l">{{$student->batch}}</span>
               </div>
            </div>
            <div class="d-flex align-items-center m-4">
               <span class="material-symbols-outlined">
                  groups
                  </span>
               <div class="d-flex flex-column ms-2 ps-2 border-start">
                  <span class="text-s">Group</span>
                  <span class="text-l">{{$student->category->name}}</span>
               </div>
            </div>
         </div>
         <div class="title-section">
            More Info
         </div>
         <div class="d-flex">
            <div class="d-flex align-items-center m-4">
               <span class="material-symbols-outlined">
                  person
               </span>
               <div class="d-flex flex-column ms-2 ps-2 border-start">
                  <span class="text-s">Gender</span>
                  <span class="text-l">{{$student->gender}}</span>
               </div>
            </div>
            <div class="d-flex align-items-center m-4">
               <span class="material-symbols-outlined">
                  calendar_today
                  </span>
               <div class="d-flex flex-column ms-2 ps-2 border-start">
                  <span class="text-s">DOB</span>
                  <span class="text-l">1990-2-2</span>
               </div>
            </div>
         </div>
         <div class="title-section">
            Address
         </div>
         <div class="d-flex">
            <div class="d-flex align-items-center m-4">
               <span class="material-symbols-outlined">
                  home
               </span>
               <div class="d-flex flex-column ms-2 ps-2 border-start">
                  <span class="text-s  c-grey">Temporary Address</span>
                  <span class="text-l">{{$student->temporaryAddress}}</span>
               </div>
            </div>
            <div class="d-flex align-items-center m-4">
               <span class="material-symbols-outlined">
                  home
               </span>
               <div class="d-flex flex-column ms-2 ps-2 border-start">
                  <span class="text-s">Permanent Address</span>
                  <span class="text-l">{{$student->permanentAddress}}</span>
               </div>
            </div>
         </div>
         <div class="title-section">
            Contact
         </div>
         <div class="d-flex align-items-center m-4">
            <span class="material-symbols-outlined">
               phone_iphone
            </span>
            <div class="d-flex flex-column ms-2 ps-2 border-start">
               <span class="text-s">Contact</span>
               <span class="text-l">{{$student->mobileNumber}}</span>
            </div>
         </div>
         <div class="title-section">
            Parent Info
         </div>
         <div class="d-flex">
            <div class="d-flex align-items-center m-4">
               <span class="material-symbols-outlined">
                  supervisor_account
                  </span>
               <div class="d-flex flex-column ms-2 ps-2 border-start">
                  <span class="text-s">Name</span>
                  <span class="text-l">{{$student->parentName}}</span>
               </div>
            </div>
            <div class="d-flex align-items-center m-4">
               <span class="material-symbols-outlined">
                  phone_iphone
               </span>
               <div class="d-flex flex-column ms-2 ps-2 border-start">
                  <span class="text-s">Contact</span>
                  <span class="text-l">{{$student->parentMobileNumber}}</span>
               </div>
            </div>
         </div>
      </div>
      <!--Delete Modal Start-->
      <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
         <div class="modal-dialog">
            <div class="modal-content">
               <div class="modal-header">
                  <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Student ?</h1>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               </div>
               <div class="modal-body">
                  Are you sure you want to delete this user.
               </div>
               <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  <form action="{{ route('student.destroy', $student->id) }}" method="POST">
                     @method('DELETE')
                     <button type="submit" class="btn btn-primary">Delete</button>
                  </form>
               </div>
            </div>
         </div>
      </div>
      <!--Delete Modal End -->
      <!-- Sections -->
      <section id="section1">
         @include('admin.pages.students.document_section')
      </section>
      <section id="section2">
         @include('admin.pages.students.attendance_section')
      </section>
      <section id="section3">
         @include('admin.pages.students.mark_section')
      </section>
   </div>
</div>

<script>
const setting = document.querySelector('#setting');
const option = document.querySelectorAll('#settingOption');
const iconSwitch = document.querySelector('#iconSwitch');


let isSettingShown = false;
setting.addEventListener('click', function(){
  if(isSettingShown){
    option.forEach(option => {
      option.style.display = 'none';
      iconSwitch.innerText = 'settings';
    });
    isSettingShown = !isSettingShown
  }else{
    option.forEach(option => {
      option.style.display = 'flex';
      iconSwitch.innerText = 'close';
    });
    isSettingShown = !isSettingShown
  }
});

const chooseFile = document.getElementById("myFile");
const imgPreview = document.getElementById("img-preview");
const updateProfilePicButton = document.getElementById("updateProfilePicButton");

chooseFile.addEventListener("change", function () {
  getImgData();
});

function getImgData() {
  const files = chooseFile.files[0];
  if (files) {
    const fileReader = new FileReader();
    fileReader.readAsDataURL(files);
    fileReader.addEventListener("load", function () {
      imgPreview.style.display = "block";
      imgPreview.innerHTML = '<img src="' + this.result + '" style="width:10rem; height:10rem;" class="profile-image" name="i"/>';
      updateProfilePicButton.style.display = "block";
    });    
  }
}
</script>
@endsection
