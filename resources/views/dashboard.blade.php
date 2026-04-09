@extends('layout.master')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card bg-primary text-white shadow">
            <div class="card-body">
                <h5 class="card-title">Tổng số sản phẩm</h5>
                <h2 class="display-4">{{ $totalProducts }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card bg-success text-white shadow">
            <div class="card-body">
                <h5 class="card-title">Tổng số danh mục</h5>
                <h2 class="display-4">{{ $totalCategories }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card shadow">
    <div class="card-header bg-white">
        <h5 class="mb-0">5 sản phẩm mới nhất</h5>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Danh mục</th>
                    <th>Ngày tạo</th>
                </tr>
            </thead>
            <tbody>
                @foreach($latestProducts as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ number_format($product->price) }} VNĐ</td>
                    <td><span class="badge bg-info">{{ $product->category->name }}</span></td>
                    <td>{{ $product->created_at->format('d/m/Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer text-end">
        <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-sm">Xem tất cả sản phẩm</a>
    </div>
</div>
@endsection