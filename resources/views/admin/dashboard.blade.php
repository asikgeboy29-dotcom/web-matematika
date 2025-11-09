<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="bg-white shadow-lg rounded-xl p-6">
            <h1 class="text-2xl font-bold text-gray-800 mb-4">Selamat datang, Admin!</h1>
            <p class="text-gray-600">Ini adalah halaman dashboard admin. Kamu bisa menambahkan fitur manajemen user, konten, atau lainnya di sini.</p>

            <div class="mt-6">
                <a href="{{ url('landing') }}" class="inline-block px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                    Kembali ke Beranda
                </a>
                <form action="{{ url('/logout') }}" method="POST" class="inline-block ml-4">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">Logout</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
