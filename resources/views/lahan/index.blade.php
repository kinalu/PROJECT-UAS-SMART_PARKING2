<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Monitoring Lahan Parkir</title>

    <!-- BOOTSTRAP 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- GOOGLE FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1e1e2f, #121212, #2c2c3a);
            /* gelap elegan */
            min-height: 100vh;
            color: #fff;
        }

        .dashboard-title {
            font-weight: 600;
        }

        .card {
            border: none;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
        }

        .table {
            color: #fff;
        }

        .table thead {
            background-color: rgba(0, 0, 0, 0.6);
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(255, 255, 255, 0.04);
        }

        .badge-custom {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
        }

        .badge-kosong {
            background-color: rgba(32, 201, 151, 0.2);
            color: #20c997;
            font-weight: 600;
        }

        .badge-terisi {
            background-color: rgba(255, 107, 107, 0.2);
            color: #ff6b6b;
            font-weight: 600;
        }

        footer {
            opacity: 0.7;
        }
    </style>
</head>

<body>

    <div class="container py-5">

        <!-- HEADER -->
        <div class="mb-4 text-center">
            <h2 class="dashboard-title">Monitoring Lahan Parkir</h2>
            <p class="mb-0">Realtime IoT Dashboard • NodeMCU ESP8266 • Laravel</p>
        </div>

        <!-- CARD TABLE -->
        <div class="card p-4">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle text-center mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Lahan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="lahan-body">
                        <tr>
                            <td colspan="3">⏳ Memuat data...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- FOOTER -->
        <footer class="text-center mt-4">
            © {{ date('Y') }} Smart Parking System
        </footer>

    </div>

    <!-- AJAX SCRIPT -->
    <script>
        async function loadLahan() {
            try {
                const res = await fetch('/lahan/data');
                const data = await res.json();

                let html = '';

                if (!Array.isArray(data) || data.length === 0) {
                    html = `<tr><td colspan="3">Data lahan belum tersedia</td></tr>`;
                } else {
                    data.forEach((l, index) => {
                        const badge = l.status === 'KOSONG' ?
                            `<span class="badge-custom badge-kosong">KOSONG</span>` :
                            `<span class="badge-custom badge-terisi">TERISI</span>`;

                        html += `<tr>
                                    <td>${index + 1}</td>
                                    <td>${l.nama_lahan}</td>
                                    <td>${badge}</td>
                                </tr>`;
                    });
                }

                document.getElementById('lahan-body').innerHTML = html;
            } catch (err) {
                console.error('Error fetch data:', err);
                document.getElementById('lahan-body').innerHTML = `<tr><td colspan="3">❌ Gagal memuat data</td></tr>`;
            }
        }

        // Load awal
        loadLahan();

        // Realtime refresh tiap 2 detik
        setInterval(loadLahan, 2000);
    </script>

</body>

</html>
