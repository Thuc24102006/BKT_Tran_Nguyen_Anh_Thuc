<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">

    <h1 class="mb-3">San phan da xoa</h1>

    <a href="{{ route('sanpham.index') }}" class="btn btn-secondary mb-3">
        ← Quay lai
    </a>

    <table class="table table-bordered table-striped text-center">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Ten san pham</th>
                <th>Thao tac</th>
            </tr>
        </thead>

        <tbody>
            @foreach($sanpham as $c)
            <tr>
                <td>{{ $c->id }}</td>
                <td>{{ $c->TenSp }}</td>
                <td>
                    <a href="{{ route('sanpham.restore', $c->id) }}" class="btn btn-success btn-sm">
                        Khoi phuc
                    </a>

                    <form action="{{ route('sanpham.forceDelete', $c->id) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Ban co chac chan muon xoa?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">
                            Xoa vinh vien
                        </button>
                    </form>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>


