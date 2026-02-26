@extends('frontend.layout.app')

@section('content')

<style>
/* Fixed Card Height */
.gallery-card {
    height: 480px;
    display: flex;
    flex-direction: column;
}

/* Fixed Image Size */
.gallery-img {
    height: 230px;
    object-fit: cover;
}

/* Fixed Content Area */
.card-body {
    flex: 1;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

/* Scroll when full content is shown */
.full-text {
    max-height: 120px;
    overflow-y: auto;
}
</style>

<!-- ***** Main Banner Area Start ***** -->

<section class="section main-banner" id="top" data-section="section1">
    <video autoplay muted loop id="bg-video">
        <source src="{{ asset('frontend/images/gallary.mp4') }}" type="video/mp4" />
    </video>

```
<div class="video-overlay header-text">
    <div class="caption">
        <h6>Graduate School of Management</h6>
        <h2><em>Our</em> Gallary</h2>
        <div class="main-button">
            <div class="scroll-to-section">
                <a href="#section2">Discover more</a>
            </div>
        </div>
    </div>
</div>
```

</section>
<!-- ***** Main Banner Area End ***** -->

<!-- ***** Gallery Section Start ***** -->

<section class="section contact" id="section2">
    <div class="container">
        <div class="row">

```
        <div class="col-md-12">
            <div class="section-heading text-center mb-4">
                <h2>Our Memories</h2>
            </div>
        </div>

        @foreach($blogs as $blog)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm gallery-card">

                    <!-- Image -->
                    <img src="{{ asset('storage/'.$blog->image) }}"
                         class="card-img-top gallery-img"
                         alt="{{ $blog->title }}">

                    <!-- Content -->
                    <div class="card-body text-center">
                        <h5 class="card-title">{{ $blog->title }}</h5>

                        <!-- Short Text -->
                        <p class="card-text short-text">
                            {{ \Illuminate\Support\Str::limit($blog->content, 120) }}
                        </p>

                        <!-- Full Text -->
                        <p class="card-text full-text d-none">
                            {{ $blog->content }}
                        </p>

                        @if(strlen($blog->content) > 120)
                            <button class="btn btn-sm btn-primary mt-auto read-more-btn">
                                Read More
                            </button>
                        @endif
                    </div>

                </div>
            </div>
        @endforeach

    </div>
</div>
```

</section>
<!-- ***** Gallery Section End ***** -->

<script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".read-more-btn").forEach(button => {
        button.addEventListener("click", function() {

            let cardBody = this.closest(".card-body");
            let shortText = cardBody.querySelector(".short-text");
            let fullText = cardBody.querySelector(".full-text");

            shortText.classList.toggle("d-none");
            fullText.classList.toggle("d-none");

            this.textContent =
                this.textContent === "Read More"
                ? "Show Less"
                : "Read More";
        });
    });
});
</script>

@endsection
