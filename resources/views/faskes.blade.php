<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Faskes</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 p-4">

<h1 class="text-2xl font-bold mb-4 text-blue-600">Dashboard Faskes</h1>

<div class="bg-white p-4 rounded shadow">
    <h2 class="font-bold mb-2">Input Request Darah</h2>

    <input class="border p-2 w-full mb-2" placeholder="Golongan darah (A/B/O/AB)">
    <input class="border p-2 w-full mb-2" placeholder="Jumlah kantong">

    <button class="bg-red-500 text-white px-4 py-2 rounded">
        Broadcast
    </button>
</div>

</body>
</html>