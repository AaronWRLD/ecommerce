@extends('components.mylayouts.layout-default')

@section('content')
<div class="container" style="margin-top: 50px;">
    <div class="row justify-content-center">
        <div class="col-md-11">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
                    <h4 class="mb-0">📦 Medical Supplies Inventory</h4>
                    <a href="{{ route('admin.products.create') }}" class="btn btn-light btn-sm fw-bold text-primary">
                        + Add New Product
                    </a>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 80px;">Photo</th>
                                    <th>Product Name</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th class="text-end px-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($products as $product)
                                    <tr>
                                        <td class="ps-3">
                                            @if($product->Image_Path)
                                                <img src="{{ asset('storage/' . $product->Image_Path) }}"
                                                     alt="Product"
                                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid #dee2e6;">
                                            @else
                                                <div style="width: 50px; height: 50px; background: #f8f9fa; border-radius: 8px; display: flex; align-items: center; justify-content: center; border: 1px dashed #ccc;">
                                                    <small class="text-muted" style="font-size: 10px;">No Image</small>
                                                </div>
                                            @endif
                                        </td>

                                        <td class="fw-bold text-dark">{{ $product->Product_Name }}</td>
                                        <td><span class="badge bg-light text-secondary border">{{ $product->Category }}</span></td>
                                        <td class="fw-bold">${{ number_format($product->Price, 2) }}</td>

                                        <td>
                                            @if($product->Stock_Count < 15)
                                                <span class="badge bg-danger">Low: {{ $product->Stock_Count }}</span>
                                            @else
                                                <span class="badge bg-success">{{ $product->Stock_Count }}</span>
                                            @endif
                                        </td>

                                        <td class="text-end px-4">
                                            <div class="btn-group">
                                                <a href="{{ route('admin.products.edit', $product->Product_ID) }}" class="btn btn-sm btn-outline-primary">
                                                    Edit
                                                </a>

                                                <form action="{{ route('admin.products.destroy', $product->Product_ID) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this product permanently?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            No products found in the catalog.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary shadow-sm">&larr; Back to Admin Dashboard</a>
            </div>

        </div>
    </div>
</div>
@endsection
