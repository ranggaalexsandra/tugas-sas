<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Barang | Dark Mode</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        /* Palet Warna Dark Mode */
        :root {
            --bg-dark: #121212; /* Latar belakang utama (Hampir Hitam) */
            --card-dark: #1e1e1e; /* Latar belakang card/kontainer */
            --text-light: #e0e0e0; /* Teks utama */
            --accent-color: #00FFFF; /* Biru-Hijau Neon (Aksen) */
            --success-dark: #28a745; /* Hijau Standar */
            --info-dark: #17a2b8; /* Biru Standar */
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-light);
        }

        .card {
            background-color: var(--card-dark);
            border: 1px solid #333; /* Border tipis */
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5); /* Shadow gelap */
        }
        .text {
            color: white;
        }
        
        /* Header Card dengan Aksen Elegan */
        .header-card {
            background: linear-gradient(45deg, #1e1e1e, #2c2c2c); 
            border-bottom: 3px solid var(--accent-color); /* Garis aksen profesional */
            color: white;
            padding: 2.5rem;
            border-radius: 12px 12px 0 0;
            box-shadow: none; /* Shadow dihilangkan karena sudah ada di .card */
        }
        
        .display-5 {
            color: var(--accent-color);
        }

        /* Styling Tabel */
        .table {
            color: var(--text-light);
            --bs-table-bg: var(--card-dark); /* Background sel */
            --bs-table-striped-bg: #292929; /* Background striping */
            --bs-table-hover-bg: #333333; /* Background hover */
            border-radius: 0 0 12px 12px;
        }

        .table th {
            background-color: #2c2c2c; /* Header kolom */
            color: white;
            border-bottom: 1px solid #444;
            text-transform: uppercase;
            font-size: 0.85rem;
        }
        
        /* Kolom Harga yang Menonjol */
        .price-col {
            font-weight: bold;
            color: var(--accent-color); /* Warna aksen untuk harga */
            text-shadow: 0 0 5px rgba(0, 255, 255, 0.3); /* Efek neon ringan */
        }
        
        /* Badge untuk Kode Barang */
        .badge.bg-primary {
            background-color: var(--accent-color) !important;
            color: #121212 !important; /* Teks gelap di atas aksen terang */
            font-weight: 600;
        }

        /* Modal Styling */
        .modal-content {
            background-color: var(--card-dark);
            color: var(--text-light);
            border: 1px solid #444;
        }
        .modal-header {
            background-color: #2c2c2c;
            border-bottom: 1px solid #444;
        }
        .btn-close {
             filter: invert(1); /* Agar tombol silang terlihat di background gelap */
        }
    </style>
</head>
<body>

    <div class="container mt-5 mb-5">
        
        {{-- Notifikasi Sukses --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card border-0">

            <div class="header-card">
                <h1 class="display-5 fw-bold"><i class="fas fa-cubes me-3"></i> SISTEM INVENTARIS DIGITAL</h1>
                <p class="lead mb-0 text-white-50">Kelola dan lihat seluruh item inventaris Anda dengan antarmuka yang profesional.</p>
            </div>

            <div class="p-4">
                
                {{-- Kontrol Aksi dan Pencarian --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <button class="btn btn-outline-info shadow-sm fw-bold" data-bs-toggle="modal" data-bs-target="#addProductModal">
                        <i class="fas fa-plus me-2"></i> Tambah Barang Baru
                    </button>
                    <div class="input-group w-50">
                        <span class="input-group-text bg-secondary border-secondary text-white"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control bg-dark text-light border-secondary" id="searchInput" placeholder="Cari Kode atau Nama Barang...">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col" style="width: 15%;">KODE BARANG</th>
                                <th scope="col" style="width: 50%;">NAMA BARANG</th>
                                <th scope="col" style="width: 25%;" class="text-end">HARGA</th>
                                <th scope="col" style="width: 10%;" class="text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody id="inventoryTableBody">
                            @foreach ($products as $product)
                            <tr>
                                <td><span class="badge bg-primary">{{ $product['code'] }}</span></td>
                                <td class="text-white">{{ $product['name'] }}</td>
                                <td class="price-col text-end text-white">
                                    Rp{{ number_format($product['price'], 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center">
                                        <a href="#" class="text-info me-2" title="Detail"><i class="fas fa-eye"></i></a>
                                        <a href="#" class="text-warning me-2" title="Edit"><i class="fas fa-edit"></i></a>
                                        <a href="#" class="text-danger" title="Hapus"><i class="fas fa-trash-alt"></i></a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 text-center text-muted">
                    Total {{ count($products) }} Barang Terdaftar
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addProductModalLabel"><i class="fas fa-box-open me-2"></i> Tambah Barang Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('inventory.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="code" class="form-label">Kode Barang</label>
                            <input type="text" class="form-control bg-dark text-light border-secondary" id="code" name="code" required>
                        </div>
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Barang</label>
                            <input type="text" class="form-control bg-dark text-light border-secondary" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="price" class="form-label">Harga (Rp)</label>
                            <input type="number" class="form-control bg-dark text-light border-secondary" id="price" name="price" required min="1000">
                        </div>
                    </div>
                    <div class="modal-footer border-top-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-info fw-bold">Simpan Barang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Skrip untuk Filter Pencarian Instan
            const searchInput = document.getElementById('searchInput');
            const tableBody = document.getElementById('inventoryTableBody');
            const rows = tableBody.getElementsByTagName('tr');

            searchInput.addEventListener('keyup', function() {
                const filter = searchInput.value.toLowerCase();

                for (let i = 0; i < rows.length; i++) {
                    // Ambil teks dari kolom Kode Barang (index 0) dan Nama Barang (index 1)
                    const code = rows[i].getElementsByTagName('td')[0].textContent.toLowerCase();
                    const name = rows[i].getElementsByTagName('td')[1].textContent.toLowerCase();

                    if (code.includes(filter) || name.includes(filter)) {
                        rows[i].style.display = "";
                    } else {
                        rows[i].style.display = "none";
                    }
                }
            });
        });
    </script>
</body>
</html>