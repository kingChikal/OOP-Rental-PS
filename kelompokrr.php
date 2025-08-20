<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental PlayStation - Game Center</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #1a1a1a;
            color: #ffffff;
            min-height: 100vh;
            padding: 20px;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: #2d2d2d;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            text-align: center;
            padding: 40px 20px;
        }

        .header::before {
            display: none;
        }

        .header::after {
            display: none;
        }

        @keyframes pulse {
            display: none;
        }

        @keyframes shimmer {
            display: none;
        }

        .header h1 {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: white;
        }

        .header p {
            font-size: 1.2rem;
            opacity: 0.9;
            font-weight: 400;
        }

        .main-content {
            padding: 40px;
            background: #2d2d2d;
        }

        .section {
            margin-bottom: 40px;
        }

        .section-title {
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 24px;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 8px;
            border-bottom: 2px solid #4a4a4a;
        }

        .ps-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .ps-item {
            background: #3a3a3a;
            border: 1px solid #4a4a4a;
            border-radius: 12px;
            padding: 24px;
            transition: all 0.2s ease;
            position: relative;
        }

        .ps-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: #6366f1;
            border-radius: 12px 12px 0 0;
        }

        .ps-item:hover {
            transform: translateY(-2px);
            border-color: #6366f1;
            box-shadow: 0 8px 24px rgba(99, 102, 241, 0.15);
        }

        .ps-code {
            font-size: 1.3rem;
            font-weight: 700;
            color: #6366f1;
            margin-bottom: 8px;
        }

        .ps-type {
            font-size: 1.1rem;
            margin-bottom: 8px;
            color: #e5e5e5;
            font-weight: 500;
        }

        .ps-price {
            font-size: 1.2rem;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 12px;
        }

        .ps-available {
            background: #22c55e;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .ps-unavailable {
            background: #ef4444;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .rental-form {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.03));
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 40px;
            border-radius: 20px;
            margin: 30px 0;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }

        .form-group label {
            display: block;
            margin-bottom: 12px;
            font-weight: 600;
            color: #ffffff;
            font-size: 1.1rem;
        }

        .form-group input, 
        .form-group select {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            color: #ffffff;
        }

        .form-group input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .form-group input:focus, 
        .form-group select:focus {
            outline: none;
            border-color: #ff006e;
            box-shadow: 0 0 0 4px rgba(255, 0, 110, 0.2);
            background: rgba(255, 255, 255, 0.08);
        }

        .btn {
            background: linear-gradient(135deg, #ff006e 0%, #8338ec 50%, #3a86ff 100%);
            color: white;
            padding: 16px 40px;
            border: none;
            border-radius: 30px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 8px 30px rgba(255, 0, 110, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 15px 40px rgba(255, 0, 110, 0.4);
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:active {
            transform: translateY(-1px) scale(1.02);
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
            box-shadow: 0 4px 15px rgba(255, 0, 110, 0.2);
        }

        .result {
            background: linear-gradient(135deg, #06d6a0 0%, #118ab2 100%);
            color: white;
            padding: 30px;
            border-radius: 20px;
            margin: 30px 0;
            font-size: 1.1rem;
            box-shadow: 0 20px 40px rgba(6, 214, 160, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
        }

        .active-rental {
            background: linear-gradient(145deg, rgba(255, 193, 7, 0.15), rgba(255, 152, 0, 0.15));
            backdrop-filter: blur(20px);
            border: 2px solid rgba(255, 193, 7, 0.3);
            padding: 30px;
            border-radius: 20px;
            margin: 30px 0;
            box-shadow: 0 20px 40px rgba(255, 193, 7, 0.2);
        }

        .timer {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #ff006e, #8338ec, #3a86ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-align: center;
            margin: 30px 0;
            font-family: 'JetBrains Mono', 'Courier New', monospace;
            text-shadow: 0 0 30px rgba(255, 0, 110, 0.3);
        }

        .icon {
            width: 28px;
            height: 28px;
            display: inline-block;
            filter: drop-shadow(0 2px 8px rgba(255, 0, 110, 0.3));
        }

        /* Glow effects untuk elemen interaktif */
        .ps-item:hover {
            box-shadow: 
                0 20px 40px rgba(255, 0, 110, 0.15),
                0 0 0 1px rgba(255, 255, 255, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
        }

        /* Dark mode optimized scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #ff006e, #8338ec);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #8338ec, #3a86ff);
        }

        /* Enhanced mobile responsiveness */
        @media (max-width: 768px) {
            .header h1 {
                font-size: 2.5rem;
            }
            
            .ps-list {
                grid-template-columns: 1fr;
            }
            
            .main-content {
                padding: 30px 20px;
            }
            
            .rental-form {
                padding: 30px 20px;
            }
            
            .timer {
                font-size: 2rem;
            }
        }

        /* Loading animation for better UX */
        @keyframes loading {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: #ffffff;
            animation: loading 1s ease-in-out infinite;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎮 Game Center</h1>
            <p>Rental PlayStation Terbaik di Kota</p>
        </div>

        <div class="main-content">
            <div class="section">
                <h2 class="section-title">
                    <span class="icon">📋</span>
                    Daftar PlayStation Tersedia
                </h2>
                <div id="ps-list"></div>
            </div>

            <div class="section">
                <h2 class="section-title">
                    <span class="icon">🎯</span>
                    Sewa PlayStation
                </h2>
                <div class="rental-form">
                    <div class="form-group">
                        <label for="customerName">Nama Pelanggan:</label>
                        <input type="text" id="customerName" placeholder="Masukkan nama Anda">
                    </div>
                    <div class="form-group">
                        <label for="psCode">Pilih PlayStation:</label>
                        <select id="psCode">
                            <option value="">-- Pilih PlayStation --</option>
                        </select>
                    </div>
                    <button class="btn" onclick="startRental()">Mulai Sewa</button>
                </div>
            </div>

            <div id="activeRental" style="display: none;">
                <div class="section">
                    <h2 class="section-title">
                        <span class="icon">⏱️</span>
                        Sedang Berlangsung
                    </h2>
                    <div class="active-rental">
                        <p><strong>Pelanggan:</strong> <span id="currentCustomer"></span></p>
                        <p><strong>PlayStation:</strong> <span id="currentPS"></span></p>
                        <p><strong>Waktu Mulai:</strong> <span id="startTime"></span></p>
                        <div class="timer" id="timer">00:00:00</div>
                        <button class="btn" onclick="endRental()">Selesai Sewa</button>
                    </div>
                </div>
            </div>

            <div id="result"></div>
        </div>
    </div>

    <script>
        // Simulasi backend PHP dalam JavaScript
        class Pelanggan {
            constructor(nama) {
                this.nama = nama;
            }
            
            getNama() {
                return this.nama;
            }
        }

        class Playstation {
            constructor(kode, jenis, hargaPerJam) {
                this.kode = kode;
                this.jenis = jenis;
                this.hargaPerJam = hargaPerJam;
                this.tersedia = true;
            }
            
            setStatus(status) {
                this.tersedia = status;
            }
        }

        class Transaksi {
            constructor(pelanggan, ps) {
                this.pelanggan = pelanggan;
                this.ps = ps;
                this.waktuMulai = new Date();
                this.waktuSelesai = null;
                this.ps.setStatus(false);
            }
            
            selesai() {
                this.waktuSelesai = new Date();
                this.ps.setStatus(true);
            }
            
            hitungBiaya() {
                if (!this.waktuSelesai) {
                    throw new Error("Transaksi belum selesai.");
                }
                
                const durasi = this.waktuSelesai - this.waktuMulai;
                const jam = durasi / (1000 * 60 * 60); // konversi ke jam
                return Math.ceil(jam) * this.ps.hargaPerJam;
            }
        }

        class RentalService {
            constructor() {
                this.daftarPS = {};
                this.transaksiAktif = [];
            }
            
            tambahPS(ps) {
                this.daftarPS[ps.kode] = ps;
            }
            
            sewa(kodePS, pelanggan) {
                if (!this.daftarPS[kodePS]) {
                    throw new Error("PS tidak ditemukan.");
                }
                
                const ps = this.daftarPS[kodePS];
                
                if (!ps.tersedia) {
                    throw new Error("PS sedang disewa.");
                }
                
                const transaksi = new Transaksi(pelanggan, ps);
                this.transaksiAktif.push(transaksi);
                return transaksi;
            }
        }

        // Inisialisasi
        const rental = new RentalService();
        let currentTransaction = null;
        let timerInterval = null;

        // Tambah data PS
        rental.tambahPS(new Playstation("PS1", "PlayStation 4", 10000));
        rental.tambahPS(new Playstation("PS2", "PlayStation 5", 15000));
        rental.tambahPS(new Playstation("PS3", "PlayStation 3", 8000));
        rental.tambahPS(new Playstation("PS4", "PlayStation 4 Pro", 12000));
        rental.tambahPS(new Playstation("PS5", "PlayStation 5 Digital", 18000));

        function formatRupiah(amount) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(amount);
        }

        function updatePSList() {
            const listElement = document.getElementById('ps-list');
            const selectElement = document.getElementById('psCode');
            
            listElement.innerHTML = '';
            selectElement.innerHTML = '<option value="">-- Pilih PlayStation --</option>';
            
            Object.values(rental.daftarPS).forEach(ps => {
                // Update list display
                const psDiv = document.createElement('div');
                psDiv.className = 'ps-item';
                
                const status = ps.tersedia 
                    ? '<span class="ps-available">✅ Tersedia</span>'
                    : '<span class="ps-unavailable">❌ Tidak Tersedia</span>';
                    
                psDiv.innerHTML = `
                    <div class="ps-code">🎮 ${ps.kode}</div>
                    <div class="ps-type">${ps.jenis}</div>
                    <div class="ps-price">${formatRupiah(ps.hargaPerJam)}/jam</div>
                    <div>${status}</div>
                `;
                
                listElement.appendChild(psDiv);
                
                // Update select options
                if (ps.tersedia) {
                    const option = document.createElement('option');
                    option.value = ps.kode;
                    option.textContent = `${ps.kode} - ${ps.jenis} (${formatRupiah(ps.hargaPerJam)}/jam)`;
                    selectElement.appendChild(option);
                }
            });
        }

        function startRental() {
            const customerName = document.getElementById('customerName').value.trim();
            const psCode = document.getElementById('psCode').value;
            
            if (!customerName) {
                alert('Mohon masukkan nama pelanggan!');
                return;
            }
            
            if (!psCode) {
                alert('Mohon pilih PlayStation!');
                return;
            }
            
            try {
                const pelanggan = new Pelanggan(customerName);
                currentTransaction = rental.sewa(psCode, pelanggan);
                
                // Update UI
                document.getElementById('currentCustomer').textContent = customerName;
                document.getElementById('currentPS').textContent = `${currentTransaction.ps.kode} - ${currentTransaction.ps.jenis}`;
                document.getElementById('startTime').textContent = currentTransaction.waktuMulai.toLocaleString('id-ID');
                document.getElementById('activeRental').style.display = 'block';
                
                // Start timer
                startTimer();
                
                // Update PS list
                updatePSList();
                
                // Clear form
                document.getElementById('customerName').value = '';
                document.getElementById('psCode').value = '';
                
                // Hide result
                document.getElementById('result').innerHTML = '';
                
            } catch (error) {
                alert(error.message);
            }
        }

        function startTimer() {
            timerInterval = setInterval(() => {
                if (currentTransaction) {
                    const now = new Date();
                    const duration = now - currentTransaction.waktuMulai;
                    const hours = Math.floor(duration / (1000 * 60 * 60));
                    const minutes = Math.floor((duration % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((duration % (1000 * 60)) / 1000);
                    
                    document.getElementById('timer').textContent = 
                        `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                }
            }, 1000);
        }

        function endRental() {
            if (currentTransaction) {
                clearInterval(timerInterval);
                currentTransaction.selesai();
                
                const biaya = currentTransaction.hitungBiaya();
                const duration = currentTransaction.waktuSelesai - currentTransaction.waktuMulai;
                const jam = (duration / (1000 * 60 * 60)).toFixed(2);
                
                document.getElementById('result').innerHTML = `
                    <div class="result">
                        <h3>💰 Transaksi Selesai</h3>
                        <p><strong>Pelanggan:</strong> ${currentTransaction.pelanggan.getNama()}</p>
                        <p><strong>PlayStation:</strong> ${currentTransaction.ps.kode} - ${currentTransaction.ps.jenis}</p>
                        <p><strong>Durasi:</strong> ${jam} jam</p>
                        <p><strong>Total Biaya:</strong> ${formatRupiah(biaya)}</p>
                    </div>
                `;
                
                document.getElementById('activeRental').style.display = 'none';
                currentTransaction = null;
                
                updatePSList();
            }
        }

        // Initialize
        updatePSList();
    </script>
</body>
</html>