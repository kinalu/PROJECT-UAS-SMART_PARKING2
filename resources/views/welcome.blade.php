<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Smart Parking Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        html,
        body {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden;
            /* 🔒 hilangkan scroll */
        }

        body {
            font-family: 'Inter', sans-serif;
            background:
                linear-gradient(rgba(15, 23, 42, 0.88), rgba(15, 23, 42, 0.88)),
                url('https://images.unsplash.com/photo-1506521781263-d8422e82f27a');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .dashboard-container {
            text-align: center;
            width: 100%;
            padding: 20px;
        }

        .title {
            color: #f9fafb;
            font-weight: 600;
            margin-bottom: 50px;
        }

        .menu-card {
            background: rgba(17, 24, 39, 0.94);
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.6);
            transition: .3s ease;
        }

        .menu-card:hover {
            transform: translateY(-10px);
        }

        .menu-card h1 {
            font-size: 60px;
        }

        .menu-card h4 {
            color: #f9fafb;
            font-weight: 600;
            font-size: 1.4rem;
        }

        .menu-card p {
            color: #cbd5f5;
            font-size: 1rem;
            margin-bottom: 24px;
        }

        .btn-custom {
            padding: 15px;
            font-size: 1.05rem;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.25s ease;
        }

        /* PARKING BUTTON */
        .btn-parking {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            border: none;
            color: #fff;
        }

        .btn-parking:hover {
            background: linear-gradient(135deg, #60a5fa, #3b82f6);
            /* lebih terang */
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.45);
            color: #fff;
        }

        /* LAHAN BUTTON */
        .btn-lahan {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border: none;
            color: #fff;
        }

        .btn-lahan:hover {
            background: linear-gradient(135deg, #4ade80, #22c55e);
            /* lebih terang */
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(34, 197, 94, 0.45);
            color: #fff;
        }
    </style>
</head>

<body>

    <div class="dashboard-container">
        <h2 class="title"> Smart Parking Dashboard</h2>

        <div class="row justify-content-center g-5">
            <div class="col-md-4">
                <div class="menu-card">
                    <h1>🚘</h1>
                    <h4>Data Parking</h4>
                    <p>Riwayat kendaraan masuk dan keluar parkiran</p>
                    <a href="{{ url('/parking') }}" class="btn btn-custom btn-parking w-100">
                        Buka Data Parking
                    </a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="menu-card">
                    <h1>🅿️</h1>
                    <h4>Status Lahan Parkir</h4>
                    <p>Monitoring ketersediaan lahan parkir</p>
                    <a href="{{ url('/lahan') }}" class="btn btn-custom btn-lahan w-100">
                        Buka Data Lahan
                    </a>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
