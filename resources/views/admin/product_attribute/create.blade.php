@extends('admin.layouts.layout')
@section('admin_page_title')
product attribut create 
@endsection
@section('admin_layout')
    <div class="card">
		<div class="card-header">
			<h5 class="card-title mb-0">Create attribut</h5>
		</div>
		<div class="card-body">
            <form action="{{ route('defaultattribute.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="attribut_name">Attribut Name</label>
                    <input type="text" class="form-control" id="attribut_name" name="attribut_name" placeholder="Enter Attribut Name">
                </div>     
                <button type="submit" class="btn btn-primary">Create Attribut</button>
            </form>
		</div>
	</div>
@endsection