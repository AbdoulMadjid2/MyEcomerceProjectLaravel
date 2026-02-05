@extends('admin.layouts.layout')
@section('admin_page_title')
categorie create
@endsection
@section('admin_layout')
    <div class="card">
		<div class="card-header">
			<h5 class="card-title mb-0">Create Category</h5>
		</div>
		<div class="card-body">
            <form action="{{ route('category.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="category_name">Category Name</label>
                    <input type="text" class="form-control" id="category_name" name="category_name" placeholder="Enter Category Name">
                </div>     
                <button type="submit" class="btn btn-primary">Create Category</button>
            </form>
		</div>
	</div>
@endsection