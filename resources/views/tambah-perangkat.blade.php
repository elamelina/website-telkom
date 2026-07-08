<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Tambah Perangkat</title>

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
            
            <form method="POST" action="{{ route('tambah-perangkat.store') }}">
                @csrf

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="form-title">Tambah Perangkat</h4>
                    
                    <div>
                        <button type="submit" class="btn-simpan">Simpan</button>
                        <a href="{{ route('data-perangkat') }}" class="btn btn-kembali ms-2">Kembali</a>
                    </div>
                </div>

                <input type="text" name="inet" class="form-control" placeholder="INET" value="{{ old('inet') }}">

                <input type="text" name="sn" class="form-control" placeholder="SN" value="{{ old('sn') }}">

                <select name="merek_perangkat" class="form-select">
                    <option value="">Pilih Merk Perangkat</option>
                    @foreach($data_merk as $merk)
                        <option value="{{ $merk->nama_merk }}" {{ old('merek_perangkat') == $merk->nama_merk ? 'selected' : '' }}>
                            {{ $merk->nama_merk }}
                        </option>
                    @endforeach
                </select>

                <select name="jenis_perangkat" class="form-select">
                    <option value="">Pilih Jenis Perangkat</option>
                    @foreach($data_jenis as $jenis)
                        <option value="{{ $jenis->nama_jenis }}" {{ old('jenis_perangkat') == $jenis->nama_jenis ? 'selected' : '' }}>
                            {{ $jenis->nama_jenis }}
                        </option>
                    @endforeach
                </select>

                <select name="nama_cs" class="form-select">
                    <option value="">Pilih Nama CS</option>
                    @foreach($data_namacs as $cs)
                        <option value="{{ $cs->nama_cs }}" {{ old('nama_cs') == $cs->nama_cs ? 'selected' : '' }}>
                            {{ $cs->nama_cs }}
                        </option>
                    @endforeach
                </select>

                <select name="status" class="form-select">
                    <option value="OK" {{ old('status') == 'OK' ? 'selected' : '' }}>OK</option>
                    <option value="NO OK" {{ old('status') == 'NO OK' ? 'selected' : '' }}>NO OK</option>
                </select>

                <select name="alasan" class="form-select">
                    <option value="">Pilih Alasan</option>
                    @foreach($data_alasan as $alasan)
                        <option value="{{ $alasan->nama_alasan }}" {{ old('alasan') == $alasan->nama_alasan ? 'selected' : '' }}>
                            {{ $alasan->nama_alasan }}
                        </option>
                    @endforeach
                </select>

                <select name="sub_alasan" class="form-select">
                    <option value="">Pilih Sub Alasan</option>
                    @foreach($data_sub_alasan as $sub)
                        <option value="{{ $sub->sub_alasan }}" {{ old('sub_alasan') == $sub->sub_alasan ? 'selected' : '' }}>
                            {{ $sub->sub_alasan }}
                        </option>
                    @endforeach
                </select>

                <input type="text" name="alasan_caps" class="form-control" placeholder="Alasan caps (k-kontak)" value="{{ old('alasan_caps') }}">

                <input type="text" name="order_id" class="form-control" placeholder="Order ID" value="{{ old('order_id') }}">

            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>