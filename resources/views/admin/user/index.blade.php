@extends('layouts.admin')
@section('page-title', 'Manajemen User')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-users-cog me-2"></i> Data User</span>
        <a href="{{ route('admin.user.create') }}" class="btn btn-sm btn-light">
            <i class="fas fa-plus me-1"></i> Tambah
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th width="100" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $i => $user)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $user->username }}</td>
                        <td><span class="badge bg-primary">{{ $user->role }}</span></td>
                        <td class="text-center">
                            <form action="{{ route('admin.user.destroy', $user) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin menghapus user ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-muted">Belum ada data user</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
