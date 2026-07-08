<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Data - Monitoring GraPARI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        body { background: #ececec; font-family: 'Segoe UI', sans-serif; }
        .navbar-custom { background: #E30613; height: 95px; }
        .logo-title { color: white; font-size: 24px; font-weight: 700; }
        
        .nav-link-header { 
            color: white !important; 
            font-size: 18px; 
            margin-left: 30px; 
            text-decoration: none; 
            font-weight: 500;
            padding-bottom: 6px;
        }
        .active-menu { border-bottom: 3px solid white; font-weight: 600; }

        .main-card { background: white; border-radius: 30px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,.04); min-height: 550px; }
        
        /* PERBAIKAN: Pembungkus luar untuk membuat garis abu-abu penuh pembatas section */
        .tab-section-container {
            border-bottom: 2px solid #efefef;
            padding-bottom: 0px;
        }
        
        .nav-tabs-custom { border-bottom: none; gap: 15px; }
        .nav-tabs-custom .nav-link { 
            border: none; 
            color: #1c1c1c; 
            font-size: 18px; 
            font-weight: 400; 
            padding: 10px 25px; 
            background: none; 
            text-decoration: none; 
            transition: 0.2s; 
            border-bottom: 3px solid transparent;
            margin-bottom: -2px; /* Menimpa garis dasar dengan sempurna */
        }
        .nav-tabs-custom .nav-link.active { 
            color: #E30613 !important; 
            border-bottom: 3px solid #E30613; 
            font-weight: 500; 
        }

        .btn-kembali {
            background: #7e7e7e;
            color: white !important;
            border-radius: 8px;
            font-weight: 600;
            padding: 8px 24px;
            font-size: 15px;
            text-decoration: none;
        }

        .btn-tambah { background: #E30613; color: white; border: none; border-radius: 10px; font-weight: 600; padding: 10px 25px; font-size: 15px; }
        .btn-tambah:hover { background: #c20510; color: white; }
        
        .btn-action-edit { background: #2EA31A; color: white; border-radius: 8px; font-weight: 600; padding: 6px 20px; font-size: 14px; border: none; display: inline-flex; align-items: center; gap: 6px; }
        .btn-action-hapus { background: #E30613; color: white; border-radius: 8px; font-weight: 600; padding: 6px 20px; font-size: 14px; border: none; display: inline-flex; align-items: center; gap: 6px; }
        
        .table-container {
            border: 1px solid #e2e8f0;
            border-radius: 15px;
            overflow: hidden;
        }
        .table-custom { margin-bottom: 0 !important; }
        .table-custom th { background-color: #f8f9fa; padding: 15px; color: #4a5568; font-weight: 600; border-bottom: 1px solid #e2e8f0; }
        .table-custom td { padding: 18px 15px; vertical-align: middle; border-bottom: 1px solid #e2e8f0; color: #2d3748; }
        .table-custom tr:last-child td { border-bottom: none; }

        /* MODIFIKASI SWEETALERT2 */
        .swal2-popup { border-radius: 30px !important; padding: 30px !important; }
        .swal2-container { backdrop-filter: blur(4px); }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid px-5">
            <span class="logo-title">Monitoring GraPARI</span>
            
            <div class="ms-auto d-flex align-items-center">
                <a href="#" class="nav-link-header" data-bs-toggle="modal" data-bs-target="#logoutModal">Logout</a>
                <a href="/data-perangkat" class="nav-link-header active-menu">Data Perangkat</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5 mb-5 px-4">
        <div class="main-card">
            
            <div class="d-flex justify-content-between align-items-center tab-section-container mb-4">
                <ul class="nav nav-tabs-custom">
                    <li class="nav-item">
                        <a class="nav-link {{ $tab == 'jenis' || !isset($tab) ? 'active' : '' }}" href="?tab=jenis">Jenis</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $tab == 'merk' ? 'active' : '' }}" href="?tab=merk">Merk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $tab == 'nama-cs' ? 'active' : '' }}" href="?tab=nama-cs">Nama CS</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $tab == 'alasan' ? 'active' : '' }}" href="?tab=alasan">Alasan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $tab == 'sub-alasan' ? 'active' : '' }}" href="?tab=sub-alasan">Sub-Alasan</a>
                    </li>
                </ul>
                <div>
                    <a href="/data-perangkat" class="btn-kembali">Kembali</a>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-5 mb-4">
                <h3 class="fw-bold m-0" style="font-size: 22px; color: #000;">Kelola {{ $title ?? 'Jenis' }}</h3>
                <button class="btn btn-tambah" onclick="tambahData()">
                    + Tambah {{ $title ?? 'Jenis' }}
                </button>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius: 12px;">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form id="globalActionForm" method="POST" style="display:none;">
                @csrf
                <div id="formMethodTarget"></div>
                <input type="text" name="nama" id="formNamaInput">
            </form>

            <div class="table-container">
                <div class="table-responsive">
                    <table class="table table-custom text-center mb-0">
                        <thead>
                            <tr>
                                <th width="10%">No.</th>
                                <th width="55%" class="text-start ps-5">Nama {{ $title ?? 'Jenis' }}</th>
                                <th width="35%">Tombol Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="text-start ps-5">{{ $item['nama'] }}</td>
                                <td>
                                    <div class="d-inline-flex gap-3 align-items-center">
                                        <button class="btn btn-action-edit" onclick="editData('{{ $item['id'] }}', '{{ $item['nama'] }}')">
                                            <i class="bi bi-pencil-fill"></i> Edit
                                        </button>
                                        
                                        <form id="deleteForm{{ $item['id'] }}" action="{{ route('kelola-data.destroy', [$tab ?? 'jenis', $item['id']]) }}" method="POST" style="display:inline; margin:0; padding:0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-action-hapus" onclick="konfirmasiHapus('{{ $item['id'] }}', '{{ $item['nama'] }}')">
                                                <i class="bi bi-trash-fill"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td>1</td>
                                <td class="text-start ps-5">ONT</td>
                                <td>
                                    <div class="d-inline-flex gap-3 align-items-center">
                                        <button class="btn btn-action-edit" onclick="editData('1', 'ONT')"><i class="bi bi-pencil-fill"></i> Edit</button>
                                        <button class="btn btn-action-hapus" onclick="konfirmasiHapus('1', 'ONT')"><i class="bi bi-trash-fill"></i> Hapus</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td class="text-start ps-5">STB</td>
                                <td>
                                    <div class="d-inline-flex gap-3 align-items-center">
                                        <button class="btn btn-action-edit" onclick="editData('2', 'STB')"><i class="bi bi-pencil-fill"></i> Edit</button>
                                        <button class="btn btn-action-hapus" onclick="konfirmasiHapus('2', 'STB')"><i class="bi bi-trash-fill"></i> Hapus</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td class="text-start ps-5">Router</td>
                                <td>
                                    <div class="d-inline-flex gap-3 align-items-center">
                                        <button class="btn btn-action-edit" onclick="editData('3', 'Router')"><i class="bi bi-pencil-fill"></i> Edit</button>
                                        <button class="btn btn-action-hapus" onclick="konfirmasiHapus('3', 'Router')"><i class="bi bi-trash-fill"></i> Hapus</button>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const currentTab = "{{ $tab ?? 'jenis' }}";
        const currentTitle = "{{ $title ?? 'Jenis' }}";

        // POP-UP TAMBAH DATA
        function tambahData() {
            Swal.fire({
                width: '450px',
                showConfirmButton: false,
                background: '#fff',
                html: `
                    <div style="padding: 10px 5px;">
                        <div style="width: 80px; height: 80px; background: #EBFEEB; border-radius: 50%; margin: 0 auto 25px auto; display: flex; justify-content: center; align-items: center;">
                            <i class="bi bi-plus-circle-fill" style="color: #2EA31A; font-size: 35px;"></i>
                        </div>
                        <h2 style="font-weight: 700; color: #1A2538; font-size: 28px; margin-bottom: 10px;">Tambah ${currentTitle}</h2>
                        <p style="color: #4A5568; font-size: 16px; line-height: 24px; margin-bottom: 25px;">Masukkan nama ${currentTitle.toLowerCase()} baru di bawah ini.</p>
                        <div class="text-start mb-4">
                            <label style="font-weight: 700; color: #1A2538; margin-bottom: 8px; display:block;">Nama ${currentTitle}</label>
                            <input type="text" id="inputNamaPopup" class="form-control" style="height: 48px; border-radius: 12px;" placeholder="Contoh input...">
                        </div>
                        <div style="display: flex; justify-content: center; gap: 15px;">
                            <button id="btnBatalPopup" style="width: 150px; height: 48px; border: none; background: #E2E8F0; border-radius: 12px; font-weight: 700; color: #4A5568; font-size: 16px;">Batal</button>
                            <button id="btnSimpanPopup" style="width: 150px; height: 48px; border: none; background: #E30613; color: white; border-radius: 12px; font-weight: 700; font-size: 16px;">Simpan</button>
                        </div>
                    </div>
                `,
                didOpen: () => {
                    document.getElementById('btnBatalPopup').onclick = function() { Swal.close(); };
                    document.getElementById('btnSimpanPopup').onclick = function() {
                        const namaValue = document.getElementById('inputNamaPopup').value;
                        if (!namaValue.trim()) { alert('Nama tidak boleh kosong!'); return; }
                        const form = document.getElementById('globalActionForm');
                        form.action = `/kelola-data/${currentTab}`;
                        document.getElementById('formMethodTarget').innerHTML = '';
                        document.getElementById('formNamaInput').value = namaValue;
                        form.submit();
                    };
                }
            });
        }

        // POP-UP EDIT DATA
        function editData(id, namaLama) {
            Swal.fire({
                width: '450px',
                showConfirmButton: false,
                background: '#fff',
                html: `
                    <div style="padding: 10px 5px;">
                        <div style="width: 80px; height: 80px; background: #E8F5E9; border-radius: 50%; margin: 0 auto 25px auto; display: flex; justify-content: center; align-items: center;">
                            <i class="bi bi-pencil-square" style="color: #2EA31A; font-size: 35px;"></i>
                        </div>
                        <h2 style="font-weight: 700; color: #1A2538; font-size: 28px; margin-bottom: 10px;">Ubah Data</h2>
                        <p style="color: #4A5568; font-size: 16px; margin-bottom: 20px;">Ubah nama ${currentTitle.toLowerCase()} di bawah ini.</p>
                        <div class="text-start mb-4">
                            <label style="font-weight: 700; color: #1A2538; margin-bottom: 8px; display:block;">Nama ${currentTitle}</label>
                            <input type="text" id="inputNamaPopup" class="form-control" style="height: 48px; border-radius: 12px;" value="${namaLama}">
                        </div>
                        <div style="display: flex; justify-content: center; gap: 15px;">
                            <button id="btnBatalPopup" style="width: 150px; height: 48px; border: none; background: #E2E8F0; border-radius: 12px; font-weight: 700; color: #4A5568; font-size: 16px;">Batal</button>
                            <button id="btnSimpanPopup" style="width: 150px; height: 48px; border: none; background: #2EA31A; color: white; border-radius: 12px; font-weight: 700; font-size: 16px;">Simpan</button>
                        </div>
                    </div>
                `,
                didOpen: () => {
                    document.getElementById('btnBatalPopup').onclick = function() { Swal.close(); };
                    document.getElementById('btnSimpanPopup').onclick = function() {
                        const namaValue = document.getElementById('inputNamaPopup').value;
                        if (!namaValue.trim()) { alert('Nama tidak boleh kosong!'); return; }
                        const form = document.getElementById('globalActionForm');
                        form.action = `/kelola-data/${currentTab}/${id}`;
                        document.getElementById('formMethodTarget').innerHTML = '<input type="hidden" name="_method" value="PUT">';
                        document.getElementById('formNamaInput').value = namaValue;
                        form.submit();
                    };
                }
            });
        }

        // POP-UP HAPUS
        function konfirmasiHapus(id, namaItem) {
            Swal.fire({
                width: '450px',
                showConfirmButton: false,
                background: '#fff',
                html: `
                    <div style="padding: 10px 5px;">
                        <div style="width: 80px; height: 80px; background: #FFF0F1; border-radius: 50%; margin: 0 auto 25px auto; display: flex; justify-content: center; align-items: center;">
                            <i class="bi bi-trash3-fill" style="color: #E30613; font-size: 35px;"></i>
                        </div>
                        <h2 style="font-weight: 700; color: #1A2538; font-size: 28px; margin-bottom: 20px;">Konfirmasi Hapus</h2>
                        <p style="color: #4A5568; font-size: 16px; line-height: 24px; margin-bottom: 30px;">Apakah Anda yakin ingin menghapus <span style="color: #E30613; font-weight: 600;">${namaItem}</span>?<br>Tindakan ini tidak dapat dibatalkan.</p>
                        <div style="display: flex; justify-content: center; gap: 15px;">
                            <button id="btnBatalPopup" style="width: 150px; height: 48px; border: none; background: #E2E8F0; border-radius: 12px; font-weight: 700; color: #4A5568; font-size: 16px;">Batal</button>
                            <button id="btnHapusPopup" style="width: 150px; height: 48px; border: none; background: #E30613; color: white; border-radius: 12px; font-weight: 700; font-size: 16px;">Ya, Hapus</button>
                        </div>
                    </div>
                `,
                didOpen: () => {
                    document.getElementById('btnBatalPopup').onclick = function() { Swal.close(); };
                    document.getElementById('btnHapusPopup').onclick = function() {
                        const deleteForm = document.getElementById('deleteForm' + id);
                        if(deleteForm) {
                            deleteForm.submit();
                        } else {
                            Swal.close();
                        }
                    };
                }
            });
        }
    </script>
</body>
</html>