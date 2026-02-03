@extends('admin.layouts.layout')
@section('admin_page_title')
category management
@endsection
@section('admin_layout')
    <div class="card">
		<div class="card-header">
			<h5 class="card-title mb-0">manage Category</h5>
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
                            <th>Category Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $cat)
                        <tr>
                            <td>{{$cat->id}}</td>
                            <td>{{$cat->category_name}}</td>
                            <td><a href="{{ route('category.edit', $cat->id) }}" class="btn btn-warning">Edit</a>
                            <form method="POST" action="{{ route('category.destroy', $cat->id) }}" style="display:inline;">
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