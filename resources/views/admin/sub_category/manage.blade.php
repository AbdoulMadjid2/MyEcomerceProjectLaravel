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
                            <th>Sub Category Name</th>
                            <th>Category</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($subcategories as $subcategory)
                        <tr>
                            <td>{{$subcategory->id}}</td>
                            <td>{{$subcategory->sub_name}}</td>
                            <td>{{$subcategory->category->category_name ?? 'No Category'}}</td>
                            <td><a href="{{ route('subcategory.edit', $subcategory->id) }}" class="btn btn-warning">Edit</a>
                            <form method="POST" action="{{ route('subcategory.destroy', $subcategory->id) }}" style="display:inline;">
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