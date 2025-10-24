@extends("website.layouts.master")
@section('content')
<style>
</style>
<div class="p-5 bg-color">
  <h4 class="text-center mt-1">Contact</h4>
  
  <div class="gradient-container p-5 rounded">
    <p class="text-l fw-bold">Get in touch</p>

    <p class="text-m fw-bold m-0">
      Visit us
    </p>
    <p class="text-s">
      ABC Street 09890
    </p>

    <p class="text-m fw-bold m-0">
      Chat with us
    </p>
    <p class="text-s">
      Our friendly team is here to help
      academy@gmail.com
    </p>
    
    <p class="text-m fw-bold m-0">
      Call us
    </p>
    <p class="text-s m-0">
      Mon-Fri 9am - 5pm
    </p>
    <p class="text-s">  
      (+977) 55-555-5555
    </p>

    <p class="text-m fw-bold m-0">
      Social Media
    </p>
    <img src="{{asset('images/website/facebook.png')}}" alt="" class="social-media-icon">
    <img src="{{asset('images/website/twitter.png')}}" alt="" class="social-media-icon"></td>
  </div>
  <div class="logo-container">
    <img src="{{asset('images/website/skrill.png')}}" alt="" class="logo">
    <img src="{{asset('images/website/asus.png')}}" alt="" class="logo">
    <img src="{{asset('images/website/intel.png')}}" alt="" class="logo">
    <img src="{{asset('images/website/discover.png')}}" alt="" class="logo">
  </div>
@endsection