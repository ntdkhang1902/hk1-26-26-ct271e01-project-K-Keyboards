@extends('layouts.admin')

@section('title', 'Khách hàng')

@section('content')
<form class="d-flex flex-wrap gap-2 mb-3" method="GET">
    <input type="search" name="q" value="{{ $q }}" class="form-control" style="max-width: 320px" placeholder="Tên, email hoặc SĐT…">
    <select name="status" class="form-select" style="max-width: 200px" onchange="this.form.submit()">
        <option value="">Tất cả tài khoản</option>
        <option value="locked" @selected(request('status') === 'locked')>Đang bị khóa</option>
    </select>
    <button class="btn btn-light-soft"><i class="bi bi-search"></i> Tìm</button>
</form>

<div class="kk-table">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Người dùng</th><th>SĐT</th><th>Vai trò</th><th>Số đơn</th><th>Ngày tạo</th><th>Trạng thái</th><th></th></tr></thead>
            <tbody>
                @foreach ($users as $u)
                    <tr>
                        <td><div class="fw-semibold">{{ $u->name }}</div><div class="small text-muted">{{ $u->email }}</div></td>
                        <td>{{ $u->phone ?? '—' }}</td>
                        <td>@if ($u->isAdmin())<span class="kk-chip">Admin</span>@else Khách hàng @endif</td>
                        <td>{{ $u->orders_count }}</td>
                        <td>{{ $u->created_at->format('d/m/Y') }}</td>
                        <td><span class="badge {{ $u->is_locked ? 'text-bg-secondary' : 'text-bg-success' }}">{{ $u->is_locked ? 'Đã khóa' : 'Hoạt động' }}</span></td>
                        <td class="text-end">
                            @unless ($u->isAdmin())
                                <form method="POST" action="{{ route('admin.users.lock', $u) }}" data-confirm="{{ $u->is_locked ? 'Mở khóa' : 'Khóa' }} tài khoản {{ $u->email }}?">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm {{ $u->is_locked ? 'btn-light-soft' : 'btn-outline-danger' }}"><i class="bi {{ $u->is_locked ? 'bi-unlock' : 'bi-lock' }}"></i> {{ $u->is_locked ? 'Mở khóa' : 'Khóa' }}</button>
                                </form>
                            @endunless
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection
