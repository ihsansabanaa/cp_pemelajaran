<?php
$conn = new mysqli('localhost', 'root', '', 'cp-pembelajaran');

echo "=== CHECKING AUDIO VIDEO DATA ===\n\n";

// Cek konsentrasi Audio Video
$result = $conn->query("SELECT * FROM konsentrasi_keahlian WHERE nama_konsentrasi LIKE '%Audio%Video%'");
echo "KONSENTRASI AUDIO VIDEO:\n";
while ($row = $result->fetch_assoc()) {
    echo "  ID: {$row['id_konsentrasi']} | {$row['nama_konsentrasi']} | Program: {$row['id_program']}\n";
    $idKonsentrasi = $row['id_konsentrasi'];

    // Cek mata pelajaran
    $mapel = $conn->query("SELECT * FROM mata_pelajaran WHERE id_konsentrasi = {$idKonsentrasi}");
    echo "  Mata Pelajaran:\n";
    if ($mapel->num_rows > 0) {
        while ($mp = $mapel->fetch_assoc()) {
            echo "    - ID: {$mp['id_mapel']} | {$mp['nama_mapel']} | Fase: {$mp['id_fase']}\n";

            // Cek CP Detail
            $cp = $conn->query("SELECT COUNT(*) as total FROM cp_detail WHERE id_mapel = {$mp['id_mapel']}");
            $cpRow = $cp->fetch_assoc();
            echo "      CP Detail: {$cpRow['total']} records\n";
        }
    } else {
        echo "    ✗ TIDAK ADA MATA PELAJARAN!\n";
    }
}

// Cek apakah ada mata pelajaran Audio Video yang tidak terikat konsentrasi
echo "\n=== MATA PELAJARAN AUDIO VIDEO (semua) ===\n";
$result2 = $conn->query("SELECT * FROM mata_pelajaran WHERE nama_mapel LIKE '%Audio%Video%'");
while ($row = $result2->fetch_assoc()) {
    echo "ID: {$row['id_mapel']} | {$row['nama_mapel']} | Konsentrasi: {$row['id_konsentrasi']} | Fase: {$row['id_fase']}\n";
}
