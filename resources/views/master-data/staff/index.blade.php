@extends('layouts.app')

@section('title', 'Data Staf')
@section('breadcrumb', 'Master Data / Staf')

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>Data Staf</h1>
            <p>Kelola data staf barbershop beserta akun login kapster.</p>
        </div>
        <div class="rb-page-actions">
            <a href="{{ route('master-data.index') }}" class="btn-rb btn-rb-outline">
                <i class="bi bi-arrow-left"></i> Master Data
            </a>
            <a href="{{ route('staff.create') }}" class="btn-rb btn-rb-primary">
                <i class="bi bi-plus-lg"></i> Tambah Staf
            </a>
        </div>
    </div>

    <div class="rb-stat-grid">
        <x-stat-card label="Total Staf" :value="$counts['total']" hint="Seluruh staf terdaftar" icon="bi-people" tone="primary" />
        <x-stat-card label="Staf Aktif" :value="$counts['active']" hint="Dapat tercatat pada absensi" icon="bi-person-check" tone="green" />
        <x-stat-card label="Staf Nonaktif" :value="$counts['inactive']" hint="Tidak dihitung pada kehadiran" icon="bi-person-dash" tone="amber" />
        <x-stat-card label="Akun Kapster" :value="$counts['with_account']" hint="Akun login terhubung ke staf" icon="bi-person-badge" tone="blue" />
    </div>

    <div class="rb-card" style="margin-top: 18px;">
        <div class="rb-card-body">
            <form method="GET" action="{{ route('staff.index') }}" class="rb-filter-bar">
                <div class="filter-field search-field">
                    <label class="form-label" for="search">Cari</label>
                    <div class="input-icon">
                        <i class="bi bi-search"></i>
                        <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Nama, telepon, jabatan, atau username">
                    </div>
                </div>
                <div class="filter-field">
                    <label class="form-label" for="status">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="active" @selected(request('status') === 'active')>Aktif</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
                    </select>
                </div>
                <div class="filter-actions">
                    <button type="submit" class="btn-rb btn-rb-primary"><i class="bi bi-funnel"></i> Filter</button>
                    <a href="{{ route('staff.index') }}" class="btn-rb btn-rb-outline">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="rb-table-card" style="margin-top: 18px;">
        @if ($staff->isEmpty())
            <div class="p-4">
                <x-empty-state icon="bi-people" title="Belum ada data staf" text="Tambahkan staf baru atau ubah filter pencarian.">
                    <a href="{{ route('staff.create') }}" class="btn-rb btn-rb-primary"><i class="bi bi-plus-lg"></i> Tambah Staf</a>
                </x-empty-state>
            </div>
        @else
            <div class="rb-table-wrap">
                <table class="rb-table">
                    <thead>
                        <tr>
                            <th>Nama Staf</th>
                            <th>Jabatan</th>
                            <th>Telepon</th>
                            <th>Akun Login</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($staff as $member)
                            <tr>
                                <td>
                                    <strong>{{ $member->staff_name }}</strong>
                                    @if ($member->address)
                                        <div class="cell-sub">{{ $member->address }}</div>
                                    @endif
                                </td>
                                <td>{{ $member->position }}</td>
                                <td>{{ $member->phone ?: '-' }}</td>
                                <td>
                                    @if ($member->user)
                                        <span class="rb-code">{{ $member->user->username }}</span>
                                        <div class="cell-sub">Kapster</div>
                                    @else
                                        <span class="text-muted">Tidak ada akun</span>
                                    @endif
                                </td>
                                <td>
                                    <x-badge :tone="$member->status === 'active' ? 'success' : 'neutral'">
                                        {{ $member->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                    </x-badge>
                                </td>
                                <td class="text-end">
                                    <div class="cell-actions">
                                        <a href="{{ route('staff.edit', $member) }}" class="btn-rb btn-rb-icon" title="Edit" aria-label="Edit {{ $member->staff_name }}">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('staff.destroy', $member) }}"
                                              data-confirm="Staf {{ $member->staff_name }} akan dihapus. Akun login kapster terkait otomatis tidak dapat digunakan."
                                              data-confirm-title="Hapus staf?" data-confirm-button="Ya, Hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-rb btn-rb-icon tone-danger" title="Hapus" aria-label="Hapus {{ $member->staff_name }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="rb-table-foot">
                <span>Menampilkan {{ $staff->firstItem() }}–{{ $staff->lastItem() }} dari {{ $staff->total() }} staf</span>
                {{ $staff->links() }}
            </div>
        @endif
    </div>
@endsection
