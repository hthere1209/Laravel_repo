@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-eye"></i> Product Details</h5>
                <div>
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-sm btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>ID:</strong></div>
                    <div class="col-sm-9">{{ $product->id }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Name:</strong></div>
                    <div class="col-sm-9"><h5>{{ $product->name }}</h5></div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Description:</strong></div>
                    <div class="col-sm-9">{{ $product->description ?? 'N/A' }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Category:</strong></div>
                    <div class="col-sm-9">
                        <span class="badge bg-info fs-6">{{ $product->category }}</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Price:</strong></div>
                    <div class="col-sm-9">
                        <h4 class="text-primary">${{ number_format($product->price, 2) }}</h4>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Quantity:</strong></div>
                    <div class="col-sm-9">
                        <span class="badge bg-{{ $product->quantity > 0 ? 'success' : 'danger' }} fs-6">
                            {{ $product->quantity }} {{ $product->quantity === 1 ? 'item' : 'items' }}
                        </span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Created At:</strong></div>
                    <div class="col-sm-9">{{ $product->created_at->format('F d, Y \a\t h:i A') }}</div>
                </div>
                <div class="row">
                    <div class="col-sm-3"><strong>Updated At:</strong></div>
                    <div class="col-sm-9">{{ $product->updated_at->format('F d, Y \a\t h:i A') }}</div>
                </div>
            </div>
            <div class="card-footer">
                <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this product? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash"></i> Delete Product
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

