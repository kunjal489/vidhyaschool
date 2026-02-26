@extends('frontend.layout.app')
@section('content')

<!-- ***** Main Banner Area Start ***** -->
  <section class="section main-banner" id="top" data-section="section1">
      <video autoplay muted loop id="bg-video">
          <source src="{{asset('frontend/images/career.mp4')}}" type="video/mp4" />
      </video>

      <div class="video-overlay header-text">
          <div class="caption">
              <h2><em>Make</em>Career</h2>
              <h6>Join Our Team</h6>
              <div class="main-button">
                  <div class="scroll-to-section"><a href="#section2">Discover more</a></div>
              </div>
          </div>
      </div>
  </section>
  <!-- ***** Main Banner Area End ***** -->

  <section class="section contact" data-section="section6">
    <div class="container">

 @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
         <div class="section-heading">
            <h2>Please complete the form below With Resume. Our team will reach out to you soon!</h2>
          </div>
<form id="contact" action="{{ route('career.apply') }}" method="post" enctype="multipart/form-data">
  @csrf
  <div class="row">

    <div class="col-md-6">
      <fieldset>
        <input name="firstname" type="text" class="form-control" placeholder="First Name" required>
      </fieldset>
    </div>

    <div class="col-md-6">
      <fieldset>
        <input name="lastname" type="text" class="form-control" placeholder="Last Name" required>
      </fieldset>
    </div>

    <div class="col-md-6">
      <fieldset>
        <input name="phone" type="text" class="form-control" placeholder="Phone" required>
      </fieldset>
    </div>

    <div class="col-md-6">
      <fieldset>
        <input name="email" type="email" class="form-control" placeholder="Your Email" required>
      </fieldset>
    </div>

    <div class="col-md-12">
      <fieldset>
        <input name="qualification" rows="6" class="form-control" placeholder="Qualification" required>
      </fieldset>
    </div>

    <!-- Choose File Field -->
    <div class="col-md-12">
      <fieldset>
        <input type="file" name="document" class="form-control" placeholder="Uplode Your Resume">
      </fieldset>
    </div>

    <div class="col-md-12">
      <fieldset>
        <button type="submit" class="button">Send Message Now</button>
      </fieldset>
    </div>

  </div>
</form>


@endsection