@extends('components.mylayouts.layout-default')

@section('content')
<div class="container" style="margin-top: 50px;">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning text-dark py-3">
                    <h5 class="mb-0">✏️ Edit: {{ $product->Product_Name }}</h5>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('admin.products.update', $product->Product_ID) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Product Name</label>
                                <input type="text" name="Product_Name" class="form-control" value="{{ $product->Product_Name }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Category</label>
                                <input type="text" name="Category" class="form-control" value="{{ $product->Category }}" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Price ($)</label>
                                <input type="number" step="0.01" name="Price" class="form-control" value="{{ $product->Price }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Stock Count</label>
                                <input type="number" name="Stock_Count" class="form-control" value="{{ $product->Stock_Count }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Points Value</label>
                                <input type="number" name="Points_Value" class="form-control" value="{{ $product->Points_Value }}">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Description</label>
                            <textarea name="Description" class="form-control" rows="3">{{ $product->Description }}</textarea>
                        </div>

                        <div class="d-flex justify-content-between pt-2">
                            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                            <button type="submit" class="btn btn-warning px-4">Update Product</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
