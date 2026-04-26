@extends('components.mylayouts.layout-default')

@section('content')
<div class="container" style="margin-top: 50px;">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white py-3">
                    <h5 class="mb-0">➕ Add New Medical Supply</h5>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Product Name</label>
                                <input type="text" name="Product_Name" class="form-control" placeholder="Standard Wheelchair" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Category</label>
                                <input type="text" name="Category" class="form-control" placeholder="Mobility" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Price ($)</label>
                                <input type="number" step="0.01" name="Price" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Stock Count</label>
                                <input type="number" name="Stock_Count" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Points Value</label>
                                <input type="number" name="Points_Value" class="form-control" value="0">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Description</label>
                            <textarea name="Description" class="form-control" rows="2"></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Product Image</label>
                            <input type="file" name="Image_Path" class="form-control" accept="image/*">
                            <div class="form-text">Choose a clear photo of the medical supply.</div>
                        </div>

                        <input type="hidden" name="Is_Featured" value="0">
                        <input type="hidden" name="Average_Rating" value="0">

                        <div class="d-flex justify-content-between pt-2">
                            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                            <button type="submit" class="btn btn-success px-4">Save Product</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
