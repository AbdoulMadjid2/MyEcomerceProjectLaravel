@extends('admin.layouts.layout')
@section('admin_page_title')
sub categorie edit
@endsection
@section('admin_layout')
    <div class="card">
		<div class="card-header">
			<h5 class="card-title mb-0">Edit Sub Category</h5>
		</div>
		<div class="card-body">
            <form action="{{ route('subcategory.update', $subcategory->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label" for="category_name">Category Name</label>
                    <input type="text" class="form-control" id="category_name" name="sub_name" value="{{ $subcategory->sub_name }}" placeholder="Enter Category Name">
                </div>   
                <div class="mb-3">
                    <label class="form-label" for="sub_name">Category</label>
                   <select name="category_id" id="category_id" class="form-control">
                        <option value="" disabled>-- Select a Category --</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ (string)$subcategory->category_id === (string)$category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach

                    </select>

                </div>    
                <button type="submit" class="btn btn-primary">Update Sub Category</button>
            </form>
		</div>
	</div>
@endsection