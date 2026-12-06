<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Chart of Account (COA)</title>
    <script src="https://cdn.jsdelivr.net/npm/vue@3/dist/vue.global.js"></script>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f3f4f6; padding: 40px; color: #333; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        h1 { margin: 0; font-size: 24px; }
        .btn { padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; color: white; font-weight: bold; text-decoration: none; }
        .btn-blue { background-color: #2563eb; }
        .btn-blue:hover { background-color: #1d4ed8; }
        .btn-green { background-color: #16a34a; margin-top: 10px; }
        .btn-green:hover { background-color: #15803d; }
        .alert-success { background-color: #dcfce7; color: #166534; padding: 12px; border-radius: 4px; margin-bottom: 16px; }
        .form-box { background-color: #f9fafb; padding: 16px; border: 1px solid #e5e7eb; border-radius: 4px; margin-bottom: 20px; }
        .form-grid { display: grid; grid-template-columns: 1fr 2fr 1fr; gap: 15px; }
        input, select { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f3f4f6; }
        .badge { background-color: #dbeafe; color: #1e40af; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; }
    </style>
</head>
<body>
    <div id="app" class="container">
        <div class="header">
            <h1>Master Chart of Account (COA)</h1>
            <a href="/" style="text-decoration: none; color: #2563eb;">&larr; Kembali ke Dashboard</a>
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <button @click="showForm = !showForm" class="btn btn-blue" style="margin-bottom: 15px;">
            Tambah COA
        </button>

        <!-- Form Tambah COA -->
        <div v-show="showForm" class="form-box">
            <form action="/chart-of-accounts" method="POST">
                @csrf
                <div class="form-grid">
                    <div>
                        <label>Kode COA</label>
                        <input type="text" name="kode" required placeholder="Contoh: 401">
                    </div>
                    <div>
                        <label>Nama Akun</label>
                        <input type="text" name="nama" required placeholder="Contoh: Gaji Karyawan">
                    </div>
                    <div>
                        <label>Kategori</label>
                        <select name="category_id" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-green">Simpan COA</button>
            </form>
        </div>

        <!-- Tabel COA -->
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Akun</th>
                    <th>Kategori</th>
                </tr>
            </thead>
            <tbody>
                @forelse($coas as $index => $coa)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td style="font-weight: bold;">{{ $coa->kode }}</td>
                    <td>{{ $coa->nama }}</td>
                    <td><span class="badge">{{ $coa->category->nama }}</span></td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center;">Belum ada data COA.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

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