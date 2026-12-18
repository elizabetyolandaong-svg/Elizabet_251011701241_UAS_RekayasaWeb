
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KlinikQ</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            margin: 0;
            color: #243047;
        }

        .nav {
            background: #145da0;
            color: white;
            padding: 15px 5%;
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav a {
            color: white;
            text-decoration: none;
            padding: 9px 12px;
            border-radius: 8px;
            transition: all .2s ease;
        }

        .nav a:hover {
            background: #ffffff25;
        }

        .nav a.active {
            background: #ffffff30;
            font-weight: bold;
            box-shadow: inset 0 0 0 1px #ffffff30;
        }

        .nav form {
            margin-left: auto;
        }

        main {
            max-width: 1050px;
            margin: 28px auto;
            padding: 0 18px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px #0001;
            margin-bottom: 18px;
        }

        input, select, textarea {
            padding: 10px;
            border: 1px solid #ccd4df;
            border-radius: 6px;
            width: 100%;
            box-sizing: border-box;
            margin: 6px 0 14px;
        }

        button, .btn {
            background: #145da0;
            color: white;
            padding: 9px 14px;
            border: 0;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
        }

        button:hover, .btn:hover {
            opacity: .9;
        }

        .danger {
            background: #b42318;
        }

        .success {
            background: #e6f7ed;
            padding: 10px;
            color: #146c43;
        }

        .error {
            background: #fdecec;
            padding: 10px;
            color: #a11;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        td, th {
            padding: 10px;
            border-bottom: 1px solid #e5e9ef;
            text-align: left;
        }

        label {
            font-weight: bold;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 14px;
        }
    </style>
</head>

<body>
<nav class="nav">
    <strong>KlinikQ</strong>

    @auth
        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('reservasis.index') }}"
           class="{{ request()->routeIs('reservasis.*') ? 'active' : '' }}">
            Reservasi
        </a>

        @if(auth()->user()->role === 'admin')
            <a href="{{ route('polis.index') }}"
               class="{{ request()->routeIs('polis.*') ? 'active' : '' }}">
                Poli
            </a>

            <a href="{{ route('dokters.index') }}"
               class="{{ request()->routeIs('dokters.*') ? 'active' : '' }}">
                Dokter
            </a>

            <a href="{{ route('jadwals.index') }}"
               class="{{ request()->routeIs('jadwals.*') ? 'active' : '' }}">
                Jadwal Dokter
            </a>
        @else
            <a href="{{ route('reservasis.create') }}"
               class="{{ request()->routeIs('reservasis.create') ? 'active' : '' }}">
                Buat Reservasi
            </a>
        @endif

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button>Keluar</button>
        </form>
    @else
        <a href="{{ route('login') }}">Login</a>
        <a href="{{ route('register') }}">Daftar</a>
    @endauth
</nav>

<main>
    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Notifikasi sukses
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: @json(session('success')),
            confirmButtonColor: '#145da0'
        });
    @endif

    // Notifikasi error validasi
    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Terjadi Kesalahan',
            html: @json($errors->all()),
            confirmButtonColor: '#145da0'
        });
    @endif

    // Konfirmasi aksi CRUD pada form Poli, Dokter, dan Jadwal
    document.querySelectorAll('form').forEach(function(form) {
        const action = new URL(form.action, window.location.origin);
        const isCrud = /\/(polis|dokters|jadwals)(\/|$)/.test(action.pathname);

        if (!isCrud) return;

        form.addEventListener('submit', function(event) {
            if (form.dataset.confirmed === 'true') return;

            event.preventDefault();

            const methodInput = form.querySelector('input[name="_method"]');
            const method = methodInput
                ? methodInput.value.toUpperCase()
                : form.method.toUpperCase();

            let title = 'Simpan perubahan?';
            let message = 'Pastikan data yang dimasukkan sudah benar.';
            let icon = 'question';
            let confirmText = 'Ya, simpan';

            if (method === 'DELETE') {
                title = 'Hapus data?';
                message = 'Data yang dihapus tidak dapat dikembalikan.';
                icon = 'warning';
                confirmText = 'Ya, hapus';
            } else if (method === 'PUT' || method === 'PATCH') {
                title = 'Perbarui data?';
                message = 'Yakin ingin menyimpan perubahan ini?';
                confirmText = 'Ya, perbarui';
            } else {
                title = 'Tambah data?';
                message = 'Yakin ingin menyimpan data baru ini?';
            }

            Swal.fire({
                title: title,
                text: message,
                icon: icon,
                showCancelButton: true,
                confirmButtonColor: '#145da0',
                cancelButtonColor: '#6c757d',
                confirmButtonText: confirmText,
                cancelButtonText: 'Batal'
            }).then(function(result) {
                if (result.isConfirmed) {
                    form.dataset.confirmed = 'true';
                    form.submit();
                }
            });
        });
    });
});
</script>

</body>
</html>
