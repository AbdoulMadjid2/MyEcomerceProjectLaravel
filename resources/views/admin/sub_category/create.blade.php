@extends('admin.layouts.layout')
@section('admin_page_title')
sub categorie create
@endsection
@section('admin_layout')
    <div class="card">
		<div class="card-header">
			<h5 class="card-title mb-0">Create Sub Category</h5>
		</div>
		<div class="card-body">
            <form action="{{ route('subcategory.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="sub_name">SUB Category Name</label>
                    <input type="text" class="form-control" id="sub_name" name="sub_name" placeholder="Enter Sub Category Name">
                </div>   
                <div class="mb-3">
                    <label class="form-label" for="category_id">Category Name</label>
                   <select name="category_id" id="category_id" class="form-control" >
                        <option value="" selected disabled>Select a Category</option>
                    @foreach($category as $categori)
                        <option value="{{ $categori->id }}">{{ $categori->category_name }}</option>
                    @endforeach
                    </select>
                </div>
                    <button type="submit" class="btn btn-primary">Create Sub Category</button>
            </form>
		</div>
	</div>
@endsection