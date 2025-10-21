@extends('layouts.myapp')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div id="page-content">
    <!--Page Title-->
    <div class="page section-header text-center">
        <div class="page-title">
            <div class="wrapper">
                <h1 class="page-width">Orders</h1>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center">
    <h3 class="my-3">
        Orders ({{ $orders->count() }})
    </h3>
</div>
<hr>

<div class="row my-2">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table dataTable table-bordered table-striped table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Country</th>
                                <th>Note</th>
                                <th>Total</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $key => $order)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $order->user->customer->first_name }} {{ $order->user->customer->last_name }}</td>
                                    <td>{{ $order->user->customer->email }}</td>
                                    <td>{{ $order->user->customer->phone }}</td>
                                    <td>{{ $order->user->customer->country }}</td>
                                    <td>{{ $order->note }}</td>
                                    <td>${{ $order->total }}</td>
                                    <td>{{ $order->created_at }}</td>
                                    <td>
                                        <a href="{{ route('orders.show', $order->id) }}" 
                                           class="btn btn-dark btn-sm" style="background-color:green; color:white;">
                                           <i class="fas fa-eye"></i>
                                        </a>

                                        <form class="d-inline" action="{{ route('orders.destroy', $order->id) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('Are you sure you want to delete this order?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
