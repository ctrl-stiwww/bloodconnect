<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - BloodConnect</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-red-50">

<div class="min-h-screen flex items-center justify-center p-6">
    <div class="flex flex-col md:flex-row bg-white rounded-3xl shadow-2xl overflow-hidden w-full max-w-6xl">

        <!-- KIRI -->
        <div class="bg-red-600 md:w-2/5 p-10 text-white flex flex-col justify-center">
            <h1 class="text-4xl font-black mb-6 leading-tight">
                Selamat Datang di Ekosistem BloodConnect
            </h1>
            <p class="mb-8 text-red-100">
                Mari mendaftarkan instansi atau dirimu untuk membantu sesama secara real-time.
            </p>
        </div>

        <!-- KANAN -->
        <div class="md:w-3/5 p-10">
            <a href="/" class="text-sm text-gray-500 hover:text-red-600 font-bold">← Kembali</a>

            <h2 class="text-3xl font-black text-gray-800 mt-4 mb-2">
                Buat Akun Baru
            </h2>
            <p class="text-gray-500 mb-6">Pilih tipe akun</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <input type="hidden" name="role" id="role_input" value="donor">

                <!-- PILIH ROLE -->
                <div class="flex gap-4 mb-6">
                    <button type="button" id="btn-donor"
                        class="flex-1 py-3 rounded-xl font-bold bg-red-600 text-white">
                        Pendonor
                    </button>

                    <button type="button" id="btn-faskes"
                        class="flex-1 py-3 rounded-xl font-bold border text-gray-500">
                        Faskes
                    </button>
                </div>

                <!-- INPUT -->
                <div class="space-y-4">
                    <input type="text" name="name" placeholder="Nama"
                        class="w-full p-3 rounded-xl border bg-gray-50" required>

                    <input type="email" name="email" placeholder="Email"
                        class="w-full p-3 rounded-xl border bg-gray-50" required>

                    <div class="grid grid-cols-2 gap-4">
                        <input type="password" name="password" placeholder="Password"
                            class="p-3 rounded-xl border bg-gray-50" required>

                        <input type="password" name="password_confirmation" placeholder="Konfirmasi"
                            class="p-3 rounded-xl border bg-gray-50" required>
                    </div>

                    <!-- KHUSUS DONOR -->
                    <div id="donor-fields" class="grid grid-cols-2 gap-4">
                        <select name="blood_type" class="p-3 rounded-xl border bg-gray-50">
                            <option value="">Golongan Darah</option>
                            <option>A</option>
                            <option>B</option>
                            <option>AB</option>
                            <option>O</option>
                        </select>

                        <input type="text" name="phone" placeholder="No WA"
                            class="p-3 rounded-xl border bg-gray-50">
                    </div>
                </div>

                <button type="submit"
                    class="mt-6 w-full bg-red-600 text-white py-3 rounded-xl font-bold">
                    Daftar
                </button>

                <p class="text-sm text-center mt-4">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-red-600 font-bold">Login</a>
                </p>
            </form>
        </div>

    </div>
</div>

<script>
const btnDonor = document.getElementById('btn-donor');
const btnFaskes = document.getElementById('btn-faskes');
const roleInput = document.getElementById('role_input');
const donorFields = document.getElementById('donor-fields');

btnDonor.onclick = () => {
    roleInput.value = 'donor';
    btnDonor.classList.add('bg-red-600','text-white');
    btnFaskes.classList.remove('bg-red-600','text-white');
    donorFields.style.display = 'grid';
}

btnFaskes.onclick = () => {
    roleInput.value = 'faskes';
    btnFaskes.classList.add('bg-red-600','text-white');
    btnDonor.classList.remove('bg-red-600','text-white');
    donorFields.style.display = 'none';
}
</script>

</body>
</html>