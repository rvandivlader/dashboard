<h1>Daftar Produk</h1>

@can('product-create')
    <a href="{{ route('products.create') }}" class="btn btn-primary">Tambah Produk</a>
@endcan

<table>
    @foreach($products as $product)
        <tr>
            <td>{{ $product->name }}</td>
            <td>
                @can('product-edit')
                    <a href="#">Edit</a>
                @endcan
                @can('product-delete')
                    <button>Hapus</button>
                @endcan
            </td>
        </tr>
    @endforeach
</table>