@extends('layouts.test')

@section('content')
    <div class="container mt-4">


        <h3 class="mb-4">Products Table</h3>
        <div class="text-right">
        <a href="/add_product" class="btn btn-sm btn-primary mb-3 mt-3 w-25">
            <i class="fas fa-plus"></i>
            أضافه منتج
        </a>
        </div>

        <table id="myTable" class="table table-striped w-100">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Image</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ number_format($item->price, 2) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>
                            <img src="{{ $item->image_path }}" alt="img" width="80" height="80">
                        </td>
                        <td class="text-nowrap">
                            <a href="{{ route('edit', $item->id) }}" class="btn btn-sm btn-success">تعديل<i class="fas fa-pen"></i></a>
                            <a href="{{ route('addProductImage', $item->id) }}" class="btn btn-sm btn-dark">أضافه صور <i class="fas fa-images"></i></a>
                            <form action="{{ route('remove_product', $item->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('هل أنت متأكد من حذف المنتج؟');">حذف <i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            $('#myTable').DataTable({
                // Arabic UI (optional)
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/ar.json'
                },
                pageLength: 10,
                order: [
                    [0, 'asc']
                ], // sort by ID
                columnDefs: [{
                        orderable: false,
                        targets: [4, 5]
                    } // disable sort on Image & Action
                ]
            });
        });
    </script>
@endpush
