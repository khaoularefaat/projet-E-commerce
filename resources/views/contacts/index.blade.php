@extends('layouts.myapp')

@section('content')

<!--Body Content-->
<div id="page-content">

    <!--Page Title-->
    <div class="page section-header text-center">
        <div class="page-title">
            <div class="wrapper">
                <h1 class="page-width">List of Messages</h1>
            </div>
        </div>
    </div>
    <!--End Page Title-->

    <div class="row">
        @foreach($contacts as $contact)
            <div class="col-sm-6 mb-3 mb-sm-0">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ $contact->subject }}</h5>

                        <div class="contact-info mb-3">
                            <span class="contact-item" style="margin-right: 15px;">
                                <i class="fa fa-user"></i> {{ $contact->user->name }}
                            </span>
                            <span class="contact-item" style="margin-right: 15px;">
                                <i class="fa fa-envelope"></i> {{ $contact->user->email }}
                            </span>
                            <span class="contact-item">
                                <i class="fa fa-phone"></i> {{ $contact->phone }}
                            </span>
                        </div>

                        <p>{{ $contact->message }}</p>

                        <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" 
                                    onclick="return confirm('Are you sure you want to delete this message?')">
                                Delete
                            </button>
                        </form>

                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>
<!--End Body Content-->

@endsection
