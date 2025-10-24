@extends("website.layouts.master")
@section('content')
<style>
</style>
<div class="pt-1 bg-color">
  <div class="d-flex container flex-wrap">

    <div class="flex-fill my-auto position-relative index-title">
      <span class="circle circle-top-position z-1">
      </span>
      <h2>Empowering Minds</h2>
      <h4 class="color-primary">Education for better future</h4>
      <span class="circle-sm circle-bottom-position z-1">
      </span>
    </div>
    <div class="d-flex justify-content-between">
      <img 
      src="https://plus.unsplash.com/premium_photo-1664299721761-75554c133879?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MjF8fHNjaG9vbCUyMHN0dWRlbnR8ZW58MHx8MHx8fDA%3D"
      alt=""
      class="index-img"
      >
      <img 
      src="https://plus.unsplash.com/premium_photo-1669652639337-c513cc42ead6?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTd8fGJvb2tzfGVufDB8fDB8fHww"
      alt=""
      class="index-img"
      >
      <img 
      src="https://images.unsplash.com/photo-1604882736764-6152df6dc4eb?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTEwfHxsZWFybmluZyUyMGxvbmclMjBwaWN8ZW58MHx8MHx8fDA%3D"
      alt=""
      class="index-img"
      >
    </div>
    
  </div>
  <div class="logo-container">
    <img src="{{asset('images/website/skrill.png')}}" alt="" class="logo">
    <img src="{{asset('images/website/asus.png')}}" alt="" class="logo">
    <img src="{{asset('images/website/intel.png')}}" alt="" class="logo">
    <img src="{{asset('images/website/discover.png')}}" alt="" class="logo">
  </div>

  <div>
    <h4 class="text-center mt-1">One of Best Institute</h4>
    <div class="highlights-card-container">
      <span class="circle circle-top-position">
      </span>
      <div class="highlights-card">
        <span class="material-symbols-outlined">
          memory
          </span>
        <span class="card-title">Technology</span>
        <p class="color-dim text-s">Equipped with the latest hardware and software for projects.</p>
      </div>

      <div class="highlights-card">
        <span class="material-symbols-outlined">
          book_4
          </span>
        <span class="card-title">Library</span>
        <p class="color-dim text-s">Offers books, digital resources, and research help.</p>
      </div>
      <div class="highlights-card">
        <span class="material-symbols-outlined">
          menu_book
        </span>
        <span class="card-title">Study Resources</span>
        <p class="color-dim text-s">Includes guides, practice tests, and reference materials.</p>
      </div>
      <div class="highlights-card">
        <span class="material-symbols-outlined">
          science
          </span>
        <span class="card-title">Practical Labs</span>
        <p class="color-dim text-s">Provides hands-on experience in science and technology labs.</p>
      </div>
      <div class="highlights-card">
        <span class="material-symbols-outlined">
          sports_basketball
          </span>
        <span class="card-title">Extracurricular Activities</span>
        <p class="color-dim text-s">Offers clubs, arts, music, and other student activities.</p>
      </div>
      <div class="highlights-card">
        <span class="material-symbols-outlined">
          sports_basketball
          </span>
        <span class="card-title">Cafeteria</span>
        <p class="color-dim text-s">Offers nutritious meal options for students and staff.</p>
      </div>
      <span class="circle circle-bottom-position">
      </span>
    </div>

    
  </div>

  <div class="d-flex flex-wrap bg-color-light">
    <div class="box text-center p-5">
      <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8c2Nob29sfGVufDB8fDB8fHww"
       alt=""
       style="height:220px;width:220px;object-fit: cover;">
    </div>
    <div class="box p-5">
      <span class="text-l fw-bold color-primary">Why Us</span>
      <p class="text-xxl fw-bold">Commited to Excellence</p>
      <p class="text-s">Welcome to Academy, where we are dedicated to nurturing the potential of every student and fostering a love of learning. Established in [Year], our academy has been a cornerstone of the community, providing a comprehensive and dynamic educational experience that prepares students for success in higher education and beyond.
        Our mission is to create a supportive and challenging environment that encourages academic achievement, personal growth, and social responsibility. We pride ourselves on our diverse and inclusive community, where students from all backgrounds are welcomed and valued.
      </p>
      <div class="input-group mb-3 w-25 m-w-200p">
        <input type="text" class="form-control" value="Learn More" readonly>
        <span class="input-group-text bg-main">
          <span class="material-symbols-outlined bg-main color-light">
            arrow_forward
          </span>
        </span>
      </div>      
    </div>
  </div>

  {{-- About Us --}}
  <div class="d-flex flex-wrap">
    <div class="box p-5">
      <span class="text-l fw-bold color-primary">About Us</span>
      <p class="text-xxl fw-bold">Commited to Excellence</p>
      <p class="text-s">Welcome to Academy, where we are dedicated to nurturing the potential of every student and fostering a love of learning. Established in [Year], our academy has been a cornerstone of the community, providing a comprehensive and dynamic educational experience that prepares students for success in higher education and beyond.
        Our mission is to create a supportive and challenging environment that encourages academic achievement, personal growth, and social responsibility. We pride ourselves on our diverse and inclusive community, where students from all backgrounds are welcomed and valued.
      </p>
      <div class="input-group mb-3 w-25 m-w-200p">
        <input type="text" class="form-control" value="Learn More" readonly>
        <span class="input-group-text bg-main">
          <span class="material-symbols-outlined bg-main color-light ">
            arrow_forward
          </span>
        </span>
      </div>      
    </div>
    <div class="box text-center p-5">
      <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8c2Nob29sfGVufDB8fDB8fHww"
       alt=""
       style="height:220px;width:220px;object-fit: cover;">
    </div>
  </div>
</div>
@endsection