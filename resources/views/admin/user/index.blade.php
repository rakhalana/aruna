@extends('base.app')

@section('title', 'Manajemen Pengguna')

@section('content')
    <div class="container-fluid p-0">
        <div class="row no-gutters">
            <!-- Sidebar -->
            @include('layouts.sidebar')

            <!-- Main Content -->
            <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-0 dashboard-main">
                @include('layouts.navbar')

                <div class="dashboard-content">
                    <div class="page-header-bar">
                        <div>
                            <h1 class="page-title">Manajemen Pengguna</h1>
                            <p class="page-subtitle">Kelola akun Admin Dinas dan Kurator yang memiliki akses ke sistem.</p>
                        </div>
                        <div class="page-actions">
                            <button type="button" class="btn-institutional btn-institutional--primary" data-toggle="modal"
                                data-target="#modalAddUser">
                                <i data-lucide="plus-circle" aria-hidden="true"></i>
                                <span>Tambah Pengguna</span>
                            </button>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert">
                            <i data-lucide="check-circle" class="mr-2"></i> {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert">
                            <i data-lucide="alert-circle" class="mr-2"></i> {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <div class="card overflow-hidden">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0" id="tableUser">
                                    <thead>
                                        <tr>
                                            <th style="width: 64px;">No</th>
                                            <th>Nama &amp; Email</th>
                                            <th>Role</th>
                                            <th>Terakhir Aktif</th>
                                            <th class="text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($users as $index => $user)
                                            <tr>
                                                <td class="text-muted small tabular-nums">{{ $index + 1 }}</td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-circle mr-3" aria-hidden="true">
                                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                                        </div>
                                                        <div>
                                                            <div class="font-weight-bold text-dark">{{ $user->name }}</div>
                                                            <small style="color: var(--color-ink-secondary);">{{ $user->email }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="status-badge {{ $user->role === 'admin' ? 'status-badge--info' : 'status-badge--success' }}">
                                                        {{ $user->role === 'admin' ? 'Admin Dinas' : 'Kurator' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if($user->last_login_at)
                                                        <span class="text-dark small">
                                                            <i data-lucide="clock" class="text-muted mr-1"
                                                                style="width: 14px; height: 14px;" aria-hidden="true"></i>
                                                            {{ $user->last_login_at->diffForHumans() }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted small font-italic">Belum pernah login</span>
                                                    @endif
                                                </td>
                                                <td class="text-right">
                                                    <div class="table-actions">
                                                        <button type="button" class="btn-table-action" data-toggle="modal"
                                                            data-target="#modalEditUser-{{ $user->id }}" title="Edit Pengguna">
                                                            <i data-lucide="pencil" class="text-primary" aria-hidden="true"></i>
                                                            <span>Edit</span>
                                                        </button>
                                                        <button type="button" class="btn-table-action btn-table-action--danger"
                                                            @if(auth()->id() == $user->id) disabled @else data-toggle="modal"
                                                            data-target="#modalDeleteUser-{{ $user->id }}" @endif
                                                            title="Hapus Pengguna">
                                                            <i data-lucide="trash-2" aria-hidden="true"></i>
                                                            <span>Hapus</span>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-5 text-muted">
                                                    <div class="d-flex flex-column align-items-center">
                                                        <i data-lucide="users" class="mb-2" style="width: 32px; height: 32px; opacity: 0.5;"></i>
                                                        <p class="mb-0">Belum ada data pengguna di sistem.</p>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modals Stack -->
                @include('modal.user.add')

                @foreach($users as $user)
                    @include('modal.user.edit', ['user' => $user])
                    @include('modal.user.delete', ['user' => $user])
                @endforeach

            </main>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $('#tableUser').DataTable({
                "language": {
                    "search": "Cari user:",
                    "lengthMenu": "Tampilkan _MENU_ data",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    "emptyTable": "Belum ada data pengguna di sistem.",
                    "paginate": {
                        "previous": "<i data-lucide='chevron-left'></i>",
                        "next": "<i data-lucide='chevron-right'></i>"
                    }
                },
                "drawCallback": function () {
                    if (window.lucide && window.lucide.icons) {
                        lucide.createIcons({ icons: lucide.icons });
                    }
                }
            });

            $(document).on('shown.bs.modal', function () {
                if (window.lucide && window.lucide.icons) {
                    lucide.createIcons({ icons: lucide.icons });
                }
            });
        });
    </script>
@endpush