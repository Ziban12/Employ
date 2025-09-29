<!DOCTYPE html>
<html>
<head>
    <title>Daftar Mesin (Inventory)</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f8f9fa;
        }
        .table-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table thead {
            background-color: #007bff;
            color: #fff;
        }
        table th, table td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }
        table tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        img {
            width: 80px;
            height: auto;
            border-radius: 4px;
        }
        .btn-export {
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="table-container">
        <h1 class="mb-4">Daftar Mesin (Inventory)</h1>

        <?php
        include 'config/dbkoneksi.php';

        // Query untuk mengambil data mesin
        $query = "SELECT * FROM tb_mesin WHERE status = 0";
        $stmt = sqlsrv_query($conn, $query);

        if ($stmt === false) {
            echo "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Data mesin gagal ditampilkan!'
                    });
                  </script>";
            die(print_r(sqlsrv_errors(), true));
        } else {
            echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: 'Data mesin berhasil ditampilkan!'
                    });
                  </script>";
        }

        // Tampilkan data dalam tabel
        echo "<table class='table table-striped table-hover'>";
        echo "<thead>
                <tr>
                    <th>Nama Mesin</th>
                    <th>Nomor Seri</th>
                    <th>Jenis Mesin</th>
                    <th>Daya Power</th>
                    <th>Bahan Bakar</th>
                    <th>Gambar</th>
                </tr>
              </thead>";
        echo "<tbody>";

        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            echo "<tr>
                    <td>{$row['nama_mesin']}</td>
                    <td>{$row['nomor_seri']}</td>
                    <td>{$row['jenis_mesin']}</td>
                    <td>{$row['daya_power']}</td>
                    <td>{$row['bahan_bakar']}</td>
                    <td><img src='module/cekmesin/uploads/{$row['gambar']}' alt='Gambar Mesin'></td>
                  </tr>";
        }

        echo "</tbody>";
        echo "</table>";
        ?>

        <button class="btn btn-primary btn-export" onclick="window.print()"><i class="fas fa-file-pdf"></i> Print Data</button>
        <a href="pages.php?p=module/cekmesin/md_mesin.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
</body>
</html>
