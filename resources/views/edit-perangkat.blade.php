<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Edit Perangkat</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #ECECEC;
            font-family: 'Segoe UI', sans-serif;
        }

        /* HEADER */
        .navbar-custom {
            background: #E61E24;
            height: 85px;
        }

        .logo-title {
            color: #fff;
            font-size: 24px;
            font-weight: 700;
        }

        .nav-link {
            color: #fff !important;
            font-size: 18px;
            margin-left: 35px;
            cursor: pointer;
        }

        .active-menu {
            border-bottom: 4px solid white;
            padding-bottom: 8px;
        }

        /* CARD */
        .form-box {
            background: #fff;
            border-radius: 25px;
            padding: 15px;
            margin-top: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,.15);
        }

        .form-title {
            font-size: 18px;
            font-weight: 700;
        }

        /* INPUT */
        .form-control,
        .form-select {
            height: 50px;
            border: 2px solid #cfcfcf;
            border-radius: 12px;
            margin-bottom: 14px;
            font-size: 16px;
        }

        .btn-simpan {
            background: #28A31A;
            color: white;
            border: none;
            border-radius: 6px;
            width: 120px;
            height: 40px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-kembali {
            background: #8B8787;
            color: white;
            border: none;
            border-radius: 6px;
            width: 120px;
            height: 40px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .btn-simpan:hover {
            background: #208415;
        }

        .btn-kembali:hover {
            background: #6d6a6a;
            color: white;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid px-4">
            <span class="logo-title">Monitoring GraPARI</span>
            
            <div class="ms-auto">
                <a href="{{ route('dashboard') }}" class="nav-link d-inline">Dashboard</a>
                <a href="{{ route('data-perangkat') }}" class="nav-link d-inline active-menu">Data Perangkat</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4">
        
        <div class="form-box">
            @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif
            
            {{-- PERBAIKAN: Menggunakan $perangkat->no untuk rute pembaruan data --}}
            <form method="POST" action="{{ route('perangkat.update', $perangkat->no) }}">
                @csrf
                @method('PUT')

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="form-title">Edit Perangkat</h4>
                    
                    <div>
                        <button type="submit" class="btn-simpan">Update</button>
                        <a href="{{ route('data-perangkat') }}" class="btn btn-kembali ms-2">Kembali</a>
                    </div>
                </div>

                <input type="text" name="inet" class="form-control" placeholder="INET" value="{{ old('inet', $perangkat->inet) }}">

                <input type="text" name="sn" class="form-control" placeholder="SN" value="{{ old('sn', $perangkat->sn) }}">

                <select name="merek_perangkat" class="form-select">
                    <option value="">Pilih Merk Perangkat</option>
                    <option value="HUAWEI" {{ old('merek_perangkat', $perangkat->merek_perangkat) == 'HUAWEI' ? 'selected' : '' }}>HUAWEI</option>
                    <option value="FIBERHOME" {{ old('merek_perangkat', $perangkat->merek_perangkat) == 'FIBERHOME' ? 'selected' : '' }}>FIBERHOME</option>
                    <option value="ZTE" {{ old('merek_perangkat', $perangkat->merek_perangkat) == 'ZTE' ? 'selected' : '' }}>ZTE</option>
                </select>

                <select name="jenis_perangkat" class="form-select">
                    <option value="">Pilih Jenis Perangkat</option>
                    <option value="STB" {{ old('jenis_perangkat', $perangkat->jenis_perangkat) == 'STB' ? 'selected' : '' }}>STB</option>
                    <option value="ONT" {{ old('jenis_perangkat', $perangkat->jenis_perangkat) == 'ONT' ? 'selected' : '' }}>ONT</option>
                    <option value="ORBIT Modem" {{ old('jenis_perangkat', $perangkat->jenis_perangkat) == 'ORBIT Modem' ? 'selected' : '' }}>ORBIT Modem</option>
                </select>

                <input type="text" name="nama_cs" class="form-control" placeholder="Nama CS" value="{{ old('nama_cs', $perangkat->nama_cs) }}">

                <select name="status" class="form-select">
                    <option value="OK" {{ old('status', $perangkat->status) == 'OK' ? 'selected' : '' }}>OK</option>
                    <option value="NO OK" {{ old('status', $perangkat->status) == 'NO OK' ? 'selected' : '' }}>NO OK</option>
                </select>

                <select name="alasan" class="form-select">
                    <option value="Tidak Digunakan" {{ old('alasan', $perangkat->alasan) == 'Tidak Digunakan' ? 'selected' : '' }}>Tidak Digunakan</option>
                    <option value="Rusak" {{ old('alasan', $perangkat->alasan) == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                </select>

                <select name="sub_alasan" class="form-select">
                    <option value="Mengurangi jumlah sambungan indihome" {{ old('sub_alasan', $perangkat->sub_alasan) == 'Mengurangi jumlah sambungan indihome' ? 'selected' : '' }}>Mengurangi jumlah sambungan indihome</option>
                </select>

                <input type="text" name="alasan_caps" class="form-control" placeholder="Alasan caps (k-kontak)" value="{{ old('alasan_caps', $perangkat->alasan_caps) }}">

                <input type="text" name="order_id" class="form-control" placeholder="Order ID" value="{{ old('order_id', $perangkat->order_id) }}">

                <input type="hidden" name="cek_cs" value="{{ old('cek_cs', $perangkat->cek_cs) }}">
                <input type="hidden" name="cek_bo" value="{{ old('cek_bo', $perangkat->cek_bo) }}">
                <input type="hidden" name="inputan" value="{{ old('inputan', $perangkat->inputan) }}">

            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>