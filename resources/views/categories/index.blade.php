<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kategori</title>
    <!-- Pakai Vue dari jsDelivr yang biasanya lebih lancar -->
    <script src="https://cdn.jsdelivr.net/npm/vue@3/dist/vue.global.js"></script>
    
    <!-- Ganti Tailwind dengan CSS manual (Offline) -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f3f4f6;
            padding: 40px;
            color: #333;
        }
        .container {
            max-width: 700px;
            margin: 0 auto;
            background: white;
            padding: 20px 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        h1 {
            margin-bottom: 20px;
            font-size: 24px;
        }
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            color: white;
            font-weight: bold;
            text-decoration: none;
        }
        .btn-blue { background-color: #2563eb; }
        .btn-blue:hover { background-color: #1d4ed8; }
        .btn-green { background-color: #16a34a; margin-top: 10px; }
        .btn-green:hover { background-color: #15803d; }
        
        .alert-success {
            background-color: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 16px;
        }
        .form-box {
            background-color: #f9fafb;
            padding: 16px;
            border: 1px solid #e5e7eb;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .form-box input {
            width: 100%;
            padding: 8px;
            margin: 8px 0 12px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th { background-color: #f3f4f6; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div id="app" class="container">
        <h1>Master Kategori</h1>

        <!-- Notifikasi -->
        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Tombol (Vue) -->
        <button @click="showForm = !showForm" class="btn btn-blue">
            Tambah Kategori
        </button>

        <!-- Form (Vue show/hide) -->
        <div v-show="showForm" class="form-box" style="margin-top: 15px;">
            <form action="/categories" method="POST">
                @csrf
                <label style="font-weight: bold;">Nama Kategori:</label>
                <input type="text" name="nama" required placeholder="Contoh: Salary">
                <button type="submit" class="btn btn-green">Simpan Kategori</button>
            </form>
        </div>

        <!-- Tabel Data -->
        <table>
            <thead>
                <tr>
                    <th class="text-center" style="width: 50px;">No</th>
                    <th>Nama Kategori</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $index => $cat)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $cat->nama }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Vue Script -->
    <script>
        const { createApp, ref } = Vue;
        createApp({ 
            setup() { 
                const showForm = ref(false); 
                return { showForm }; 
            } 
        }).mount('#app');
    </script>
</body>
</html>