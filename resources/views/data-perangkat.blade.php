<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Monitoring GraPARI</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #ececec;
            font-family: 'Segoe UI', sans-serif;
        }

        /* HEADER */
        .navbar-custom {
            background: #E30613;
            min-height: 95px;
            padding-top: 10px;
            padding-bottom: 10px;
        }

        .logo-title {
            color: white;
            font-size: 24px;
            font-weight: 700;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            font-size: 18px;
            margin-left: 25px;
            cursor: pointer;
            position: relative;
            padding: 8px 0 !important;
            transition: color 0.3s ease, border-color 0.3s ease;
            border-bottom: 4px solid transparent;
        }

        .nav-link:hover {
            color: #ffffff !important;
        }

        .active-menu {
            color: #ffffff !important;
            border-bottom: 4px solid white;
            font-weight: 600;
        }

        /* FILTER */
        .filter-box {
            background: white;
            border-radius: 25px;
            padding: 25px;
            box-shadow: 0 10px 25px rgba(0,0,0,.15);
        }

        .btn-merah {
            background: #F00010;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 10px 25px;
            font-weight: 700;
            transition: background 0.3s ease;
        }
        .btn-merah:hover {
            background: #c60010;
            color: white;
        }

        .btn-hijau {
            background: #2EA31A;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 10px 25px;
            font-weight: 700;
        }

        .search-box {
            height: 55px;
            border-radius: 12px;
        }

        .form-select,
        .form-control {
            height: 55px;
            border-radius: 12px;
        }

        .table-box {
            background: white;
            border-radius: 25px;
            padding: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,.15);
        }

        .status-ok {
            background: #29b321;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
        }

        .status-not-ok {
            background: #e30613;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
        }

        table {
            font-size: 12px;
        }

        /* CSS POPUP LOGOUT SMOOTH TRANSITION */
        .logout-modal {
            border: none;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }

        /* Membuat transisi pemunculan modal lebih mengalun */
        .modal.fade .modal-dialog {
            transition: transform 0.3s ease-out, opacity 0.3s ease-out;
            transform: scale(0.95);
        }
        .modal.show .modal-dialog {
            transform: scale(1);
        }

        .telkomsel-title {
            margin-bottom: 25px;
            color: #E30613;
            font-size: 24px;
            font-style: normal;
            font-weight: 700;
            line-height: 32px;
            letter-spacing: 0.6px;  
        }

        .logout-title {
            font-weight: 700;
            margin-bottom: 25px;
            color: #1E2939;
            font-size: 30px;
            font-style: normal;
            line-height: 36px;
            letter-spacing: 0.6px;
        }

        .logout-question {
            margin-bottom: 15px;
            color: #364153;
            font-size: 18px;
            font-style: normal;
            font-weight: 400;
            line-height: 28px;
            letter-spacing: 0.6px;
        }

        .logout-desc {
            color: #6A7282;
            font-size: 14px;
            font-style: normal;
            font-weight: 400;
            line-height: 20px;
            letter-spacing: 0.6px;
        }

        .btn-cancel {
            width: 180px;
            height: 60px;
            background: #E5E5E5;
            border: 2px solid #BDBDBD;
            border-radius: 14px;
            color: #364153;
            font-family: Arial, sans-serif;
            font-size: 18px;
            font-style: normal;
            font-weight: 700;
            line-height: 28px;
            letter-spacing: 0.6px;
            transition: background 0.2s ease;
        }

        .btn-cancel:hover {
            background: #d6d6d6;
        }

        .btn-logout {
            width: 180px;
            height: 60px;
            background: #FF0015;
            border: none;
            border-radius: 14px;
            color: #FFF;
            font-family: Arial, sans-serif;
            font-size: 18px;
            font-style: normal;
            font-weight: 700;
            line-height: 28px;
            letter-spacing: 0.6px;
            transition: background 0.2s ease;
        }

        .btn-logout:hover {
            background: #d90012;
        }

        .modal-backdrop {
            transition: opacity 0.3s ease-in-out !important;
        }

        .modal-backdrop.show {
            opacity: .6;
        }

        /* MENU BUTTON */
        .btn-menu-merah {
            background: #E30613;
            color: #fff;
            border: none;
            border-radius: 14px;
            width: 210px;
            height: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 15px;
            font-weight: 700;
            transition: .3s;
        }

        .btn-menu-merah:hover {
            background: #c60010;
            color: #fff;
        }

        .btn-download {
            background: #299B1B;
            color: #fff;
            border: none;
            border-radius: 14px;
            width: 210px;
            height: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 15px;
            font-weight: 700;
            transition: .3s;
        }

        .btn-download:hover {
            background: #218116;
            color: #fff;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid px-4">
            <span class="logo-title">Monitoring GraPARI</span>
            
            <div class="ms-auto d-flex align-items-center">
                {{-- Menu Dashboard HANYA muncul jika User adalah Admin --}}
                @if(strtolower(auth()->user()->role) === 'admin')
                    <a href="/dashboard" class="nav-link">Dashboard</a>
                @endif

                <a href="/data-perangkat" class="nav-link active-menu">Data Perangkat</a>
                <a href="#" class="nav-link" data-bs-toggle="modal" data-bs-target="#logoutModal">
                    Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius: 14px;">
                <strong>Berhasil!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="filter-box">
            
            {{-- MENU DI ATAS FILTER --}}
            <div class="d-flex flex-wrap gap-3 mb-3">
                {{-- Tambah Perangkat HANYA muncul jika User BUKAN Admin --}}
                @if(strtolower(auth()->user()->role) !== 'admin')
                    <a href="{{ route('tambah-perangkat') }}" class="btn btn-merah d-inline-flex align-items-center">
                        + Tambah Perangkat
                    </a>  
                @endif

                {{-- MENU KHUSUS ADMIN (Kelola Data & Kelola Akun) --}}
                @if(strtolower(auth()->user()->role) === 'admin')
                    <a href="{{ route('kelola-data.index') }}" class="btn btn-menu-merah">
                        Kelola Data
                    </a>

                    <a href="{{ route('kelola-akun') }}" class="btn btn-primary d-inline-flex align-items-center justify-content-center" style="border-radius: 14px; width: 210px; height: 48px; font-weight: 700;">
                        Kelola Akun
                    </a>
                @endif

                {{-- Download Excel (Bisa diakses semua role) --}}
                <a href="{{ route('download.excel') }}" class="btn btn-download">
                    Download Excel
                </a>
            </div>

            <form action="{{ route('data-perangkat') }}" method="GET">
                <div class="input-group mb-3">
                    <input 
                        type="text" 
                        name="sn"
                        class="form-control search-box" 
                        placeholder="Cari berdasarkan SN perangkat"
                        value="{{ request('sn') }}"
                    >
                    <input type="hidden" name="jenis_perangkat" value="{{ request('jenis_perangkat') }}">
                    <input type="hidden" name="merek_perangkat" value="{{ request('merek_perangkat') }}">
                    
                    <button type="submit" class="btn btn-primary" style="border-radius: 12px; padding: 0 25px;">Search</button>
                </div>
            </form>

            <form action="{{ route('data-perangkat') }}" method="GET">
                <input type="hidden" name="sn" value="{{ request('sn') }}">

                <div class="mb-3">
                    <select name="jenis_perangkat" class="form-select">
                        <option value="">Semua Jenis</option>
                        @foreach($jenis as $item_jenis)
                            <option value="{{ $item_jenis }}" {{ request('jenis_perangkat') == $item_jenis ? 'selected' : '' }}>
                                {{ $item_jenis }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <select name="merek_perangkat" class="form-select">
                        <option value="">Semua Merk</option>
                        @foreach($merk as $item_merk)
                            <option value="{{ $item_merk }}" {{ request('merek_perangkat') == $item_merk ? 'selected' : '' }}>
                                {{ $item_merk }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn-merah">
                    Filter
                </button>

                <a href="{{ route('data-perangkat') }}" class="btn btn-secondary ms-2" style="border-radius: 12px; padding: 10px 25px; font-weight: 700;">
                    Reset
                </a>
            </form>
        </div>

        <div class="table-box mt-5">
            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal Update</th>
                            <th>Tanggal Dibuat</th>
                            <th>Terakhir Diubah Oleh</th>
                            <th>INET</th>
                            <th>SN</th>
                            <th>Jenis</th>
                            <th>Merk</th>
                            <th>Status</th>
                            <th>Nama CS</th>
                            <th>Alasan</th>
                            <th>Sub-Alasan</th>
                            <th>Alasan Caps</th>
                            <th>Order ID</th>
                            {{-- TAMPILKAN HEADER AKSI HANYA UNTUK ADMIN --}}
                            @if(strtolower(auth()->user()->role) === 'admin')
                                <th width="120">Tombol Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($perangkat as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->tanggal_update ?? '-' }}</td>
                            <td>{{ $item->created_at ? $item->created_at->format('d-m-Y H:i') : '-' }}</td>
                            <td>{{ optional($item->userUpdate)->username ?? '-' }}</td>
                            <td>{{ $item->inet }}</td>
                            <td>{{ $item->sn }}</td>
                            <td>{{ $item->jenis_perangkat }}</td>
                            <td>{{ $item->merek_perangkat ?? '-' }}</td>
                            <td>
                                @if($item->status == 'OK')
                                    <span class="status-ok">OK</span>
                                Presentasi Status Bukan OK --}}
                                @else
                                    <span class="status-not-ok">{{ $item->status }}</span>
                                @endif
                            </td>
                            <td>{{ $item->nama_cs }}</td>
                            <td>{{ $item->alasan }}</td>
                            <td>{{ $item->sub_alasan }}</td>
                            <td>{{ $item->alasan_caps ?? '-' }}</td>
                            <td>{{ $item->order_id ?? '-' }}</td>
                            {{-- TAMPILKAN KOLOM AKSI HANYA UNTUK ADMIN --}}
                            @if(strtolower(auth()->user()->role) === 'admin')
                            <td>
                                <a href="{{ route('perangkat.edit', $item->no) }}" class="btn btn-warning btn-sm fw-bold px-3 mb-1 text-dark" style="border-radius: 8px; width: 100%;">
                                    Edit
                                </a>
                                
                                <form id="deleteForm{{ $item->no }}" action="{{ route('perangkat.destroy', $item->no) }}" method="POST" style="display:block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-danger btn-sm fw-bold px-3" style="border-radius: 8px; width: 100%;" onclick="hapusData('{{ $item->no }}','{{ $item->sn }}')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ strtolower(auth()->user()->role) === 'admin' ? '15' : '14' }}" class="text-center text-muted p-4">
                                Belum ada data perangkat terdaftar.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- MODAL LOGOUT --}}
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content logout-modal">
                <div class="modal-body text-center p-5">
                    <h2 class="telkomsel-title">TELKOMSEL</h2>
                    <h1 class="logout-title">Logout</h1>
                    <p class="logout-question">Anda yakin ingin keluar dari aplikasi?</p>
                    <p class="logout-desc">Kamu harus login kembali setelah keluar.</p>

                    <div class="d-flex justify-content-center gap-3 mt-4">
                        <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Batal</button>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-logout">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function hapusData(no, sn) {
            Swal.fire({
                width: '530px',
                showConfirmButton: false,
                background: '#fff',
                html: `
                    <div style="padding:5px">
                        <div style="width:70px; height:70px; background:#ffebee; border-radius:50%; margin:auto; display:flex; justify-content:center; align-items:center; border:2px solid #ffcdd2;">
                            <div style="width:50px; height:50px; background:#E30613; border-radius:50%; display:flex; justify-content:center; align-items:center; color:white; font-size:22px;">
                                🗑️
                            </div>
                        </div>
                        <br>
                        <span style="background:#FFF3CD; color:#B7791F; padding:6px 18px; border-radius:20px; font-weight:bold; font-size:14px;">
                            ⚠ PERINGATAN
                        </span>
                        <br><br>
                        <h2 style="font-weight:700; color:#1F2937;">Hapus Data Perangkat?</h2>
                        <p style="color:#6B7280; font-size:17px;">Anda akan menghapus data perangkat dengan</p>
                        <div style="display:inline-block; background:#F3F4F6; border:1px solid #D1D5DB; padding:10px 20px; border-radius:12px; font-size:16px; font-weight:bold;">
                            No : ${no} &nbsp;&nbsp; | &nbsp;&nbsp; SN : ${sn}
                        </div>
                        <br><br>
                        <p style="color:#6B7280; font-size:16px;">
                            Tindakan ini <span style="color:red;font-weight:bold">tidak dapat dibatalkan</span> dan data akan hilang permanen.
                        </p>
                        <hr>
                        <div style="display:flex; justify-content:center; gap:20px;">
                            <button id="btnBatal" style="width:170px; height:50px; border:none; background:#E5E7EB; border-radius:12px; font-weight:bold; color:#374151;">
                                Batal
                            </button>
                            <button id="btnHapus" style="width:170px; height:50px; border:none; background:#E30613; color:white; border-radius:12px; font-weight:bold;">
                                Ya, Hapus
                            </button>
                        </div>
                    </div>
                `,
                didOpen: () => {
                    document.getElementById('btnBatal').onclick = function() {
                        Swal.close();
                    };
                    document.getElementById('btnHapus').onclick = function() {
                        document.getElementById('deleteForm' + no).submit();
                    };
                }
            });
        }
    </script>
</body>
</html>