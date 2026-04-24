<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Donor</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 p-4">

<h1 class="text-2xl font-bold mb-4 text-red-600">Dashboard Donor</h1>

<div class="bg-white p-4 rounded shadow mb-4">
    <p class="font-bold">Status Donor:</p>
    <p class="text-green-600">Layak Donor</p>
    <p class="text-sm text-gray-500">Terakhir donor: 60 hari lalu</p>
</div>

<div class="bg-white p-4 rounded shadow">
    <h2 class="font-bold mb-2">🚨 Permintaan Darurat</h2>
    <p>RS Bogor - Golongan O+ - Butuh 3 orang</p>

    <div class="mt-3 space-x-2">
        <button class="bg-red-500 text-white px-3 py-1 rounded">Terima</button>
        <button class="bg-gray-400 text-white px-3 py-1 rounded">Tolak</button>
    </div>
</div>

</body>
</html>