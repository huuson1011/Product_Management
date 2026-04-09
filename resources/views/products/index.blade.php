@extends('layout.master')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark">Danh sách sản phẩm</h3>
    <a href="{{ route('products.create') }}" class="btn btn-primary shadow-sm px-4">
        + Thêm sản phẩm
    </a>
</div>

<!-- Bộ lọc và Tìm kiếm -->
<div class="card p-3 mb-4 shadow-sm border-0 bg-white">
    <form action="{{ route('products.index') }}" method="GET" class="row g-3">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control" placeholder="Tìm tên sản phẩm..." value="{{ request('search') }}">
        </div>
        <div class="col-md-4">
            <select name="sort" class="form-select">
                <option value="">Sắp xếp theo giá</option>
                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Giá tăng dần</option>
                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Giá giảm dần</option>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-dark w-100">Lọc dữ liệu</button>
        </div>
    </form>
</div>

<!-- Bảng danh sách -->
<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 text-center">
            <thead class="table-dark">
                <tr>
                    <th width="10%">Ảnh</th>
                    <th width="30%">Tên sản phẩm</th>
                    <th width="20%">Giá bán</th>
                    <th width="15%">Danh mục</th>
                    <th width="25%">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                 style="width: 60px; height: 60px; object-fit: cover;" 
                                 class="rounded shadow-sm border">
                        @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center mx-auto" style="width: 60px; height: 60px;">
                                <small class="text-muted">No Pic</small>
                            </div>
                        @endif
                    </td>
                    <td class="text-start fw-semibold">{{ $product->name }}</td>
                    <td class="fw-bold text-danger">{{ number_format($product->price) }} VNĐ</td>
                    <td>
                        <span class="badge rounded-pill bg-info text-dark px-3">{{ $product->category->name }}</span>
                    </td>
                    <td>
                        <!-- Cụm nút bấm Sửa và Xóa -->
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('products.edit', $product->id) }}" 
                               class="btn btn-warning btn-sm px-3 shadow-sm" 
                               title="Sửa sản phẩm">
                               Sửa
                            </a>
                            
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                                @csrf 
                                @method('DELETE')
                                <button type="submit" 
                                        class="btn btn-danger btn-sm px-3 shadow-sm" 
                                        onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không?')">
                                    Xóa
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-5 text-muted">Không tìm thấy sản phẩm nào phù hợp.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Khu vực phân trang -->
<div class="d-flex justify-content-center mt-4 mb-5 pagination-wrapper">
    {{ $products->appends(request()->query())->links('pagination::bootstrap-5') }}
</div>

<style>
    /* CSS ẩn dòng chữ "Showing..." */
    .pagination-wrapper nav div:first-child {
        display: none !important;
    }
    .pagination-wrapper nav .flex.items-center.justify-between {
        display: block !important;
        text-align: center;
    }
    .pagination-wrapper p.text-muted {
        display: none !important;
    }
    
    /* Làm đẹp hàng trong bảng */
    .table tbody tr:hover {
        background-color: rgba(0,0,0,.02);
    }
    .btn-sm {
        font-size: 0.85rem;
        font-weight: 500;
    }
</style>
@endsection