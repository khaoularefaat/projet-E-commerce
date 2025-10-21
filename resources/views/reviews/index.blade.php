@extends('layouts.myapp')

@section('content')
<!-- Body Content -->
<div id="page-content">

    <!-- Page Title -->
    <div class="page section-header text-center">
        <div class="page-title">
            <div class="wrapper">
                <h1 class="page-width">Customer Reviews</h1>
            </div>
        </div>
    </div>
    <!-- End Page Title -->

    <div class="container mt-4">
        <div class="row justify-content-center">

            @foreach($reviews as $review)
            <div class="card mb-3 position-relative" style="max-width: 540px;">

                <!-- Bouton supprimer avec confirmation -->
                <a href="#" class="position-absolute" 
                   style="top: 8px; left: 8px; z-index: 10; color: inherit;"
                   onclick="event.preventDefault();
                            if(confirm('Are you sure you want to delete this review?')) {
                                document.getElementById('delete-review-{{ $review->id }}').submit();
                            }">
                    <i class="icon anm anm-times-l"></i>
                </a>

                <!-- Formulaire caché pour la suppression -->
                <form id="delete-review-{{ $review->id }}" 
                      action="{{ route('reviews.destroy', $review->id) }}" 
                      method="POST" 
                      style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>

                <div class="row g-0">
                    <div class="col-md-4">
                        <img src="{{ asset($review->product->images->first()->path) }}" 
                             class="img-fluid rounded-start" alt="{{ $review->product->name }}">
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">
                            <p class="card-text">
                                <small class="text-body-secondary">
                                    <i class="fa fa-calendar"></i> {{ $review->created_at }}
                                </small>
                            </p>
                            <h5 class="card-title">{{ $review->title }}</h5>
                            <p class="card-text">{{ $review->comment }}</p>
                            <div class="contact-info mb-3">
                                <span class="contact-item me-3"><i class="fa fa-user"></i> {{ $review->user->name }}</span>
                                <span class="contact-item me-3"><i class="fa fa-envelope"></i> {{ $review->user->email }}</span>
                                <span class="contact-item"><i class="fa fa-phone"></i> {{ $review->phone }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

        </div>
    </div>

</div>
<!-- End Body Content -->
@endsection
