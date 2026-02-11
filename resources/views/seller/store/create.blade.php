@extends('seller.layouts.layout')
@section('seller_page_title')
seller store create
@endsection
@section('seller_layout')
 <div class="card">
		<div class="card-header">
			<h5 class="card-title mb-0">Create store</h5>
		</div>
		<div class="card-body">
            <form action="{{ route('vendor.store.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="store_name">Store Name</label>
                    <input type="text" class="form-control" id="store_name" name="store_name" placeholder="Enter Store Name">
                </div> 
                <div class="mb-3">
                    <label class="form-label" for="store_slug">Store Slug</label>
                    <input type="text" class="form-control" id="store_slug" name="store_slug" placeholder="Enter Store Slug">
                </div> 
                <div class="mb-3">
                    <label class="form-label" for="detail">Store Detail</label>
                    <textarea class="form-control" id="detail" name="detail" placeholder="Enter Store Detail"></textarea>
                </div> 
                <button type="submit" class="btn btn-primary">Create Store</button>
            </form>
		</div>
	</div>
@endsection