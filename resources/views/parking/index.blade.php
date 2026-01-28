<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Smart Parking Dashboard</title>

    <!-- BOOTSTRAP 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- GOOGLE FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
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

        .MASUK {
            color: #20c997;
            font-weight: 600;
        }

        .KELUAR {
            color: #ff6b6b;
            font-weight: 600;
        }

        .badge-custom {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
        }

        .badge-masuk {
            background-color: rgba(32, 201, 151, 0.2);
            color: #20c997;
        }

        .badge-keluar {
            background-color: rgba(255, 107, 107, 0.2);
            color: #ff6b6b;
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
            <h2 class="dashboard-title">Smart Parking Monitoring</h2>
            <p class="mb-0">Realtime IoT Dashboard • NodeMCU ESP8266 • Laravel</p>
        </div>

        <!-- CARD TABLE -->
        <div class="card p-4">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle text-center mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Plat Mobil</th>
                            <th>Nama</th>
                            <th>Lahan</th>
                            <th>Waktu Masuk</th>
                            <th>Waktu Keluar</th>
                            <th>Durasi (menit)</th>
                            <th>Tarif (Rp)</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="parking-body">
                        <tr>
                            <td colspan="9">⏳ Memuat data...</td>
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
        // Map RFID ke nama pengguna
        const rfidMap = {
            "E1DF5B53": "Dadang",
            "1132E16": "Dudung",
            "C0CCFC5F": "Diding",
            "E1B98853": "Dodong"
        };

        function formatWaktu(waktu) {
            if (!waktu) return '-';
            let date = new Date(waktu);
            return date.toLocaleString('id-ID', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
        }

        function loadParking() {
            fetch("{{ url('/parking/data') }}")
                .then(res => res.json())
                .then(data => {
                    let html = '';

                    if (data.length === 0) {
                        html = `<tr><td colspan="9">Belum ada data parkir</td></tr>`;
                    } else {
                        data.forEach((p, i) => {
                            let statusBadge = p.status === 'MASUK' ?
                                `<span class="badge-custom badge-masuk">MASUK</span>` :
                                `<span class="badge-custom badge-keluar">KELUAR</span>`;

                            let namaUser = rfidMap[p.rfid_uid] || "-";

                            html += `
                                <tr>
                                    <td>${i + 1}</td>
                                    <td>${p.rfid_uid}</td>
                                    <td>${namaUser}</td>
                                    <td>${p.lahan ? p.lahan.nama_lahan : '-'}</td>
                                    <td>${formatWaktu(p.waktu_masuk)}</td>
                                    <td>${formatWaktu(p.waktu_keluar)}</td>
                                    <td>${p.durasi_menit ?? '-'}</td>
                                    <td>${p.tarif ? 'Rp ' + p.tarif : '-'}</td>
                                    <td>${statusBadge}</td>
                                </tr>
                            `;
                        });
                    }

                    document.getElementById('parking-body').innerHTML = html;
                })
                .catch(err => console.error(err));
        }

        loadParking();
        setInterval(loadParking, 3000);
    </script>

</body>

</html>
