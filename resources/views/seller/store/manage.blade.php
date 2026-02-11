@extends('seller.layouts.layout')
@section('seller_page_title')
seller store manage
@endsection
@section('seller_layout')
<div class="card">
		<div class="card-header">
			<h5 class="card-title mb-0">manage store</h5>
		</div>
		<div class="card-body">
             @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Store Name</th>
                            <th>Slug</th>
                            <th>User ID</th>
                            <th>Detail</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stores as $store)
                        <tr>
                            <td>{{$store->id}}</td>
                            <td>{{$store->store_name}}</td>
                            <td>{{$store->slug}}</td>
                            <td>{{$store->user_id}}</td>
                            <td>{{$store->detail}}</td>
                            <td><a href="{{ route('vendor.store.edit', $store->id) }}" class="btn btn-warning">Edit</a>
                            <form method="POST" action="{{ route('vendor.store.destroy', $store->id) }}" style="display:inline;">
                                @csrf
                                @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button></form></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
		</div>
	</div>
@endsection