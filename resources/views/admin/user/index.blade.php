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

                <div class="px-4 py-3 dashboard-content" data-aos="fade-up">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="font-weight-bold text-primary mb-1">Manajemen Pengguna</h4>
                            <p class="text-muted small mb-0">Kelola akun administrator dan kurator sistem.</p>
                        </div>
                        <button class="btn btn-primary rounded-pill px-4 shadow-sm" data-toggle="modal"
                            data-target="#modalAddUser">
                            <i data-lucide="plus-circle" class="mr-2"></i>Tambah Pengguna
                        </button>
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

                    <div class="card border-0 shadow-sm rounded-lg overflow-hidden">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0" id="tableUser">
                                    <thead class="bg-light text-muted small uppercase tracking-wider">
                                        <tr>
                                            <th class="pl-4 py-3" style="width: 50px;">No</th>
                                            <th class="py-3">Nama & Email</th>
                                            <th class="py-3">Role</th>
                                            <th class="py-3">Terakhir Aktif</th>
                                            <th class="py-3 pr-4 text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($users as $index => $user)
                                            <tr>
                                                <td class="pl-4 text-muted small">{{ $index + 1 }}</td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-circle mr-3"
                                                            style="width: 40px; height: 40px; background: #e3f2fd; color: #0d6efd; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-weight: bold;">
                                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                                        </div>
                                                        <div>
                                                            <h6 class="mb-0 font-weight-bold text-dark">{{ $user->name }}</h6>
                                                            <small class="text-muted">{{ $user->email }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge badge-pill {{ $user->role === 'admin' ? 'badge-primary' : 'badge-info' }} px-3 py-2">
                                                        {{ ucfirst($user->role) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if($user->last_login_at)
                                                        <span class="text-dark small">
                                                            <i data-lucide="clock" class="text-muted mr-1"
                                                                style="width: 14px; height: 14px;"></i>
                                                            {{ $user->last_login_at->diffForHumans() }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted small italic">Belum pernah login</span>
                                                    @endif
                                                </td>
                                                <td class="pr-4 text-right">
                                                    <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                                                        <button class="btn btn-sm btn-white border-right" data-toggle="modal"
                                                            data-target="#modalEditUser-{{ $user->id }}" title="Edit User">
                                                            <i data-lucide="edit-3" class="text-primary mr-1"
                                                                style="width: 14px;"></i> Edit
                                                        </button>
                                                        <button class="btn btn-sm btn-white text-danger"
                                                            @if(auth()->id() == $user->id) disabled @else data-toggle="modal"
                                                            data-target="#modalDeleteUser-{{ $user->id }}" @endif
                                                            title="Hapus User">
                                                            <i data-lucide="trash-2" class="mr-1" style="width: 14px;"></i>
                                                            Hapus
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
                    lucide.createIcons();
                }
            });

            $(document).on('shown.bs.modal', function () {
                lucide.createIcons();
            });
        });
    </script>
@endpush