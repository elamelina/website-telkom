<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Kelola Akun - Monitoring GraPARI</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #F5F6FA;
            font-family: 'Segoe UI', sans-serif;
        }

        /* NAVBAR */
        .navbar-custom {
            background: #E30613;
            height: 90px;
            padding: 0 40px;
            display: flex;
            align-items: center;
        }

        .logo-title {
            color: white;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: .3px;
        }

        .nav-link {
            color: #fff !important;
            font-size: 17px;
            font-weight: 500;
            margin-left: 25px;
            cursor: pointer;
            text-decoration: none;
        }

        .active-menu {
            border-bottom: 4px solid white;
            padding-bottom: 12px;
        }

        /* CARD MAIN CONTAINER */
        .card-custom {
            background: white;
            border-radius: 28px;
            padding: 30px 28px;
            box-shadow: 0 12px 35px rgba(0,0,0,.12);
            min-height: 610px;
            border: none;
            margin: 20px auto;
        }

        .title-kelola {
            font-size: 20px;
            font-weight: 700;
            color: #1F2937;
            margin-bottom: 5px;
        }

        .subtitle-kelola {
            font-size: 15px;
            color: #6B7280;
            margin-bottom: 0;
        }

        hr {
            border-color: #E5E7EB;
        }

        /* TOMBOL UTAMA */
        .btn-kembali {
            background: #8A8A8A;
            border: none;
            color: white !important;
            padding: 9px 24px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s;
        }

        .btn-kembali:hover {
            background: #707070;
        }

        .btn-tambah-akun {
            background: #2EA31A;
            border: none;
            color: white !important;
            padding: 9px 24px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s;
        }

        .btn-tambah-akun:hover {
            background: #238213;
        }

        /* TOMBOL UPDATE */
        .btn-update {
            background: #3B82F6;
            border: none;
            color: white !important;
            border-radius: 12px;
            width: 110px;
            height: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s;
            cursor: pointer;
        }

        .btn-update:hover {
            background: #2563EB;
            transform: translateY(-1px);
        }

        /* CONTAINER TABEL */
        .table-responsive-container {
            border-radius: 18px;
            border: 1px solid #D6DCE6;
            overflow: hidden;
        }

        .table thead {
            background: #F7F8FA;
        }

        .table th {
            font-size: 16px;
            color: #374151;
            font-weight: 700;
            padding: 18px;
            border-bottom: 1px solid #E5E7EB;
        }

        .table td {
            padding: 18px;
            vertical-align: middle;
            color: #4B5563;
            font-size: 16px;
            border-bottom: 1px solid #E5E7EB;
        }

        /* BADGE ROLE */
        .badge-admin {
            background: #FFE5E5;
            color: #F44336;
            padding: 2px 18px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            display: inline-block;
        }

        .badge-staff {
            background: #E4F0FF;
            color: #2E6BFF;
            padding: 2px 18px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            display: inline-block;
        }

        .password-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            font-size: 18px;
        }

        /* STYLING MODAL CUSTOM */
        .modal-content-custom {
            border-radius: 28px !important;
            padding: 25px 20px;
            border: none !important;
            box-shadow: 0 15px 45px rgba(0,0,0,.15);
        }

        .icon-circle-blue {
            background-color: #EBF3FF;
            color: #3B82F6;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 24px;
            margin-bottom: 15px;
        }

        .icon-circle-green {
            background-color: #EBFEEB;
            color: #2EA31A;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 24px;
            margin-bottom: 15px;
        }

        .modal-title-custom {
            font-size: 22px;
            font-weight: 700;
            color: #111827;
        }

        .modal-subtitle-custom {
            font-size: 14px;
            color: #6B7280;
            margin-top: 2px;
            margin-bottom: 25px;
        }

        .form-label-custom {
            font-size: 15px;
            font-weight: 600;
            color: #1F2937;
            margin-bottom: 8px;
        }

        .input-group-custom {
            position: relative;
        }

        .form-control-custom {
            border-radius: 12px !important;
            border: 1px solid #D1D5DB;
            padding: 12px 45px 12px 16px;
            font-size: 15px;
            color: #374151;
            transition: 0.2s;
        }

        .form-control-custom:focus {
            border-color: #3B82F6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        .toggle-password-icon {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #9CA3AF;
            cursor: pointer;
            z-index: 10;
            font-size: 16px;
        }

        .btn-modal-cancel {
            background: #E5E7EB;
            color: #374151 !important;
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 12px;
            border: none;
            width: 140px;
            transition: 0.2s;
        }

        .btn-modal-cancel:hover {
            background: #D1D5DB;
        }

        .btn-modal-submit {
            background: #3B82F6;
            color: white !important;
            font-weight: 600;
            padding: 12px 24px;
            border-radius: 12px;
            border: none;
            width: 190px;
            transition: 0.2s;
            box-shadow: 0 4px 10px rgba(59, 130, 246, 0.2);
        }

        .btn-modal-submit:hover {
            background: #2563EB;
        }

        .btn-modal-success {
            background: #2EA31A;
            color: white !important;
            font-weight: 600;
            padding: 12px 24px;
            border-radius: 12px;
            border: none;
            width: 190px;
            transition: 0.2s;
            box-shadow: 0 4px 10px rgba(46, 163, 26, 0.2);
        }

        .btn-modal-success:hover {
            background: #238213;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom mb-4">
        <div class="container-fluid px-5 d-flex justify-content-between align-items-center">
            <span class="logo-title">Monitoring GraPARI</span>
            
            <div class="d-flex align-items-center">
                <a href="{{ route('logout') }}" 
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
                   class="nav-link">
                     Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>

                <a href="{{ route('data-perangkat') }}" class="nav-link active-menu">
                    Data Perangkat
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-5">
        <div class="card-custom">
            
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h1 class="title-kelola">Kelola Akun</h1>
                    <p class="subtitle-kelola">Kelola username dan password untuk akun pengguna</p>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-tambah-akun" data-bs-toggle="modal" data-bs-target="#tambahAkunModal">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Akun
                    </button>
                    <a href="{{ route('data-perangkat') }}" class="btn btn-kembali">
                        Kembali
                    </a>
                </div>
            </div>

            <hr class="my-3">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px;">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger" style="border-radius: 12px;">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="table-responsive-container mt-4">
                <table class="table text-center align-middle">
                    <thead>
                        <tr>
                            <th width="80">No.</th>
                            <th class="text-start" style="padding-left: 30px;">Username</th>
                            <th>Role</th>
                            <th>Password</th>
                            <th>Update Terakhir</th>
                            <th width="180">Tombol Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $index => $user)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="text-start" style="padding-left: 30px;">{{ $user->username }}</td>
                            <td>
                                @if(strtolower($user->role) == 'admin')
                                    <span class="badge-admin">Staff Back Office</span>
                                @else
                                    <span class="badge-staff">Customer Service</span>
                                @endif
                            </td>
                            <td>
                                <div class="password-container">
                                    <span>••••••••</span>
                                    <i class="bi bi-eye-slash text-muted" style="cursor: default;"></i>
                                </div>
                            </td>
                            <td>
                                {{ $user->updated_at ? $user->updated_at->format('Y-m-d H:i') : '-' }}
                            </td>
                            <td>
                                <button type="button" class="btn btn-update" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#updatePasswordModal"
                                        data-username="{{ $user->username }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 13 13" fill="none">
                                        <path d="M4.33333 11.3751C5.82833 11.3751 7.04167 10.1617 7.04167 8.66672C7.04167 8.11422 6.87375 7.60505 6.59208 7.17714L8.39583 5.37339L9.36542 6.34297L10.1292 5.57922L9.15958 4.60964L9.75 4.01922L10.9904 5.25964L11.7542 4.49589L10.5138 3.25547L11.2125 2.55672L10.4488 1.79297L5.82292 6.4188C5.395 6.13714 4.88042 5.96922 4.33333 5.96922C2.83833 5.96922 1.625 7.18255 1.625 8.67755C1.625 10.1726 2.83833 11.3859 4.33333 11.3859V11.3751ZM4.33333 7.04172C5.22708 7.04172 5.95833 7.77297 5.95833 8.66672C5.95833 9.56047 5.22708 10.2917 4.33333 10.2917C3.43958 10.2917 2.70833 9.56047 2.70833 8.66672C2.70833 7.77297 3.43958 7.04172 4.33333 7.04172Z" fill="white"/>
                                    </svg>
                                    Update
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <div class="modal fade" id="tambahAkunModal" tabindex="-1" aria-labelledby="tambahAkunModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 460px;">
            <div class="modal-content modal-content-custom">
                <div class="modal-body p-2">
                    
                    <form action="{{ route('akun.store') }}" method="POST" id="formTambahAkun">
                        @csrf
                        
                        <div class="d-flex flex-column align-items-center text-center">
                            <div class="icon-circle-green">
                                <i class="bi bi-person-plus-fill"></i>
                            </div>
                            <h2 class="modal-title-custom" id="tambahAkunModalLabel">Tambah Akun Baru</h2>
                            <p class="modal-subtitle-custom">Daftarkan akun pengguna baru ke dalam sistem.</p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label form-label-custom">Username</label>
                            <input type="text" name="username" class="form-control form-control-custom w-100" style="padding-right: 16px;" placeholder="Masukkan username baru" required autocomplete="off">
                        </div>

                        <div class="mb-3">
                            <label class="form-label form-label-custom">Role Akses</label>
                            <select name="role" class="form-select form-control-custom w-100" style="padding-right: 16px;" required>
                                <option value="" disabled selected>Pilih Role</option>
                                <option value="admin">Staff Back Office</option>
                                <option value="staff">Customer Service</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label form-label-custom">Password</label>
                            <div class="input-group-custom">
                                <input type="password" name="password" class="form-control form-control-custom w-100" placeholder="Minimal 6 karakter" required minlength="6">
                                <i class="bi bi-eye toggle-password-icon"></i>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label form-label-custom">Konfirmasi Password</label>
                            <div class="input-group-custom">
                                <input type="password" name="password_confirmation" class="form-control form-control-custom w-100" placeholder="Ulangi password" required>
                                <i class="bi bi-eye toggle-password-icon"></i>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center gap-3 mt-2">
                            <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn-modal-success">Simpan Akun</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="updatePasswordModal" tabindex="-1" aria-labelledby="updatePasswordModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 460px;">
            <div class="modal-content modal-content-custom">
                <div class="modal-body p-2">
                    
                    <form action="{{ route('akun.update') }}" method="POST" id="formUpdatePassword">
                        @csrf
                        @method('PUT')
                        
                        <input type="hidden" name="username" id="modalTargetUsername">

                        <div class="d-flex flex-column align-items-center text-center">
                            <div class="icon-circle-blue">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M15.4999 7.5L17.7999 9.8C17.9868 9.98323 18.2381 10.0859 18.4999 10.0859C18.7617 10.0859 19.013 9.98323 19.1999 9.8L21.2999 7.7C21.4831 7.51307 21.5858 7.26175 21.5858 7+C21.5858 6.73825 21.4831 6.48693 21.2999 6.3L18.9999 4M20.9999 2L11.3999 11.6" stroke="#3B82F6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M7.5 21C10.5376 21 13 18.5376 13 15.5C13 12.4624 10.5376 10 7.5 10C4.46243 10 2 12.4624 2 15.5C2 18.5376 4.46243 21 7.5 21Z" stroke="#3B82F6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <h2 class="modal-title-custom" id="updatePasswordModalLabel">Update Password</h2>
                            <p class="modal-subtitle-custom">Perbarui password untuk akun ini.</p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label form-label-custom">Password saat ini</label>
                            <div class="input-group-custom">
                                <input type="password" name="current_password" class="form-control form-control-custom w-100" placeholder="Masukkan password saat ini" required>
                                <i class="bi bi-eye toggle-password-icon"></i>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label form-label-custom">Password baru</label>
                            <div class="input-group-custom">
                                <input type="password" name="password" class="form-control form-control-custom w-100" placeholder="Minimal 6 karakter" required minlength="6">
                                <i class="bi bi-eye toggle-password-icon"></i>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label form-label-custom">Konfirmasi password baru</label>
                            <div class="input-group-custom">
                                <input type="password" name="password_confirmation" class="form-control form-control-custom w-100" placeholder="Ulangi password baru" required>
                                <i class="bi bi-eye toggle-password-icon"></i>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center gap-3 mt-2">
                            <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn-modal-submit">Update Password</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Pengiriman data username dinamis ke input hidden form update
            const updateModal = document.getElementById('updatePasswordModal');
            updateModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget; 
                const username = button.getAttribute('data-username'); 
                document.getElementById('modalTargetUsername').value = username;
            });

            // Fungsi Intip / Sembunyikan Password (Toggle Show/Hide)
            const togglePasswordIcons = document.querySelectorAll('.toggle-password-icon');
            togglePasswordIcons.forEach(icon => {
                icon.addEventListener('click', function () {
                    const inputField = this.previousElementSibling;
                    
                    if (inputField.type === 'password') {
                        inputField.type = 'text';
                        this.classList.remove('bi-eye');
                        this.classList.add('bi-eye-slash');
                    } else {
                        inputField.type = 'password';
                        this.classList.remove('bi-eye-slash');
                        this.classList.add('bi-eye');
                    }
                });
            });
        });
    </script>
</body>
</html>