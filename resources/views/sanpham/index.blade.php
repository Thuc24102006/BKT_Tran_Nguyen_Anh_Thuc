<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }
        

        .header {
            background-color: #333;
            color: white;
            padding: 15px 20px;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 60px;
        }
        

        .menu-left {
            width: 200px;
            background-color: #f4f4f4;
            position: fixed;
            top: 60px;
            left: 0;
            bottom: 0;
            padding: 20px 0;
            border-right: 1px solid #ddd;
        }
        
        .menu-left a {
            display: block;
            padding: 10px 20px;
            color: #333;
            text-decoration: none;
            border-left: 3px solid transparent;
        }
        
        .menu-left a:hover {
            background-color: #e0e0e0;
            border-left-color: #007bff;
        }
        
        .menu-left a.active {
            background-color: #007bff;
            color: white;
        }
        
        .content {
            margin-left: 200px;
            margin-top: 60px;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <div class="header d-flex align-items-center justify-content-between">
        <div>
            <span class="fw-bold fs-5">📦 Quản Lý Sản Phẩm</span>
        </div>
        <div>
            <span class="me-3">Xin chào, Admin</span>
            <span class="badge bg-light text-dark">AD</span>
        </div>
    </div>
    
    <div class="menu-left">
        <a href="{{ route('sanpham.index') }}" class="{{ request()->routeIs('sanpham.*') ? 'active' : '' }}">
            📦 Sản phẩm
        </a>

    </div>

    <div class="content">
        <div class="container">
            <h1 class="mb-4">Danh sách sản phẩm</h1>

            <div class="mb-3">
                <a class="btn btn-primary" href="{{ route('sanpham.create') }}">
                    + Thêm sản phẩm
                </a>

                <a class="btn btn-secondary" href="{{ route('sanpham.trash') }}">
                    Lịch sử xóa
                </a>
            </div>

            <table class="table table-bordered table-hover text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Tên Sản Phẩm</th>
                        <th>Loại</th>
                        <th>Giá</th>
                        <th>Nhà cung cấp</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($sanpham as $c)
                    <tr>
                        <td>{{ $c->id }}</td>
                        <td>{{ $c->TenSp }}</td>
                        <td>{{ $c->Loai }}</td>
                        <td>{{ number_format((float)$c->Gia, 0, ',', '.') }} VNĐ</td>
                        <td>{{ $c->Nhacungcap }}</td>
                        <td>
                            <a class="btn btn-warning btn-sm" href="{{ route('sanpham.edit', $c->id) }}">
                                Sửa
                            </a>

                            <form action="{{ route('sanpham.delete', $c->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Xóa sản phẩm?')">
                                    Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="d-flex justify-content-center">
                {{ $sanpham->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>