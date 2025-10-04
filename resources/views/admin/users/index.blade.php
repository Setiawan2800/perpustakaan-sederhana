@extends('masteradminlte.layout') {{-- Sesuaikan dengan layout yang kamu gunakan --}}

@section('content')
<div class="container">
    <h2>Daftar Anggota</h2>
    <form action="{{ route('users.index') }}" method="GET" class="mb-3">
        <input type="text" name="search" class="form-control" placeholder="Cari anggota..." value="{{ request('search') }}">
        <button type="submit" class="btn btn-primary mt-2">Cari</button>
    </form>
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

    
    <table class="table table-striped mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Level</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->username }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ ucfirst($user->levell) }}</td> {{-- Menampilkan level dengan huruf awal kapital --}}
                <td>
                    {{-- <a href="{{ route('users.edit', $user->id_user) }}" class="btn btn-warning"><i class="fa fa-solid fa-edit"></i>Edit</a> --}}
                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning"><i class="fa fa-solid fa-edit"></i> Edit</a>

                    {{-- <form action="{{ route('kategoris.destroy', $kategori->id_kategori) }}" method="POST" style="display:inline;" class="delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-danger delete-button">
                            <i class="fa fa-trash"></i> Hapus
                        </button>
                    </form> --}}
                    {{-- <form action="{{ route('users.destroy', $user->id_user) }}" method="POST" style="display:inline;" class="delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-danger delete-button">
                            <i class="fa fa-trash"></i> Hapus
                        </button>
                    </form> --}}
                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;" class="delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger delete-button">
                            <i class="fa fa-trash"></i> Hapus
                        </button>
                    </form>
                    
                    
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">Tidak ada anggota yang terdaftar.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    {{ $users->links() }}

</div>
@endsection
