@extends('masteradminlte.layout') {{-- Sesuaikan dengan layout yang kamu gunakan --}}

@section('content')
<div class="container">
    <h2>Daftar Anggota</h2>
    <table class="table table-striped mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Level</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->username }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ ucfirst($user->levell) }}</td> {{-- Menampilkan level dengan huruf awal kapital --}}
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
