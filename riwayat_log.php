<style>
/* === Modern Clean UI Override (Riwayat Log) === */
body {
    background-color: #f4f6f9 !important;
    color: #1e293b !important;
    font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif !important;
}

.card,
.card-box,
.box,
.panel,
.table-responsive,
.log-container {
    background-color: #ffffff !important;
    color: #1e293b !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 12px !important;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05) !important;
}

h1, h2, h3, h4, h5, h6 {
    color: #0f172a !important;
    font-weight: 700 !important;
}

.btn,
button,
a.btn {
    border-radius: 8px !important;
    font-weight: 600 !important;
}

table {
    background-color: #ffffff !important;
    color: #1e293b !important;
    width: 100% !important;
}

table thead th {
    background-color: #f1f5f9 !important;
    color: #1e293b !important;
    font-size: 0.75rem !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.04em !important;
    border-bottom: 1px solid #cbd5e1 !important;
    padding: 12px 14px !important;
}

table tbody td {
    background-color: #ffffff !important;
    color: #1e293b !important;
    border-bottom: 1px solid #e2e8f0 !important;
    padding: 11px 14px !important;
    vertical-align: middle !important;
}

table tbody tr:hover td {
    background-color: #f8fafc !important;
}
</style>
/* === Desain Kartu Log Modern (Sesuai Referensi) === */
        body {
            background-color: #f4f6f9 !important;
            color: #1e293b !important;
        }

        /* Tombol Kembali Modern */
        .btn-command-center {
            background-color: #0d6efd !important;
            color: #ffffff !important;
            border-radius: 8px !important;
            font-weight: 600 !important;
            padding: 6px 12px !important;
            transition: all 0.15s ease !important;
        }

        .btn-command-center:hover {
            background-color: #0b5ed7 !important;
            transform: translateY(-1px) !important;
        }

        /* Kontainer Log Putih Bersih */
        .log-container {
            background-color: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px !important;
            padding: 20px !important;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06) !important;
        }

        /* Header Tabel Rapi */
        table.log-table thead th {
            background-color: #f1f5f9 !important;
            color: #1e293b !important;
            font-size: 0.76rem !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.04em !important;
            border-bottom: 2px solid #cbd5e1 !important;
            padding: 12px 14px !important;
        }

        /* Isi Tabel */
        table.log-table tbody td {
            border-color: #e2e8f0 !important;
            padding: 12px 14px !important;
            vertical-align: middle !important;
        }

        /* Badge Aksi (Warna-warni) */
        .badge-action {
            display: inline-block !important;
            padding: 4px 8px !important;
            font-size: 0.7rem !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.05em !important;
            border-radius: 6px !important;
            color: #ffffff !important;
            text-align: center !important;
            min-width: 65px !important;
        }
        .badge-hapus { background-color: #dc3545 !important; /* Merah */ }
        .badge-tambah { background-color: #198754 !important; /* Hijau */ }
        .badge-input { background-color: #0d6efd !important;  /* Biru */  }
// Di dalam perulangan foreach log
<?php foreach ($logs as $log): ?>
    <tr>
        <td class="text-nowrap"><?php echo date('Y-m-d\nH:i:s', strtotime($log['waktu'])); ?></td>
        
        <!-- Terapkan Badge Aksi di Sini -->
        <td>
            <?php
                $action_class = '';
                $action_text = strtoupper($log['aksi']); // Misal: "Hapus" -> "HAPUS"

                if (stripos($log['aksi'], 'hapus') !== false) {
                    $action_class = 'badge-hapus';
                } elseif (stripos($log['aksi'], 'tambah') !== false) {
                    $action_class = 'badge-tambah';
                } elseif (stripos($log['aksi'], 'input') !== false) {
                    $action_class = 'badge-input';
                } else {
                    $action_class = 'badge-input'; // Default ke biru
                }
            ?>
            <span class="badge-action <?php echo $action_class; ?>">
                <?php echo htmlspecialchars($action_text); ?>
            </span>
        </td>

        <td><?php echo htmlspecialchars($log['detail_kejadian']); ?></td>
        <td><?php echo htmlspecialchars($log['pelapor']); ?></td>
        <td class="text-muted"><?php echo htmlspecialchars($log['kelas']); ?></td>
    </tr>
<?php endforeach; ?>
