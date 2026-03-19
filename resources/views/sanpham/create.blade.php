<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            Them san pham
        </div>

        <div class="card-body">
            <form action="{{ route('sanpham.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Ten san pham</label>
                    <input type="text" name="name" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Loai</label>
                    <input type="text" name="address" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Gia</label>
                    <input type="email" name="email" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Nhacungcap</label>
                    <input type="text" name="phone" class="form-control">
                </div>

                <button class="btn btn-success">Them</button>
                <a href="{{ route('sanpham.index') }}" class="btn btn-secondary">Thoat</a>
            </form>
        </div>
    </div>
</div>


