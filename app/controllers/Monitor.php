<?php
class Monitor extends Controller {
    public function data() {
        require_once __DIR__ . '/../core/Database.php';
        $db = new Database();
        $conn = $db->getConnection();
        // Gabungkan aktivitas datang dan pulang, urutkan waktu terbaru
        $sql = "SELECT nama, waktu_datang AS waktu, status_datang AS status FROM absensi WHERE waktu_datang IS NOT NULL\n"
            ."UNION ALL\n"
            ."SELECT nama, waktu_pulang AS waktu, status_pulang AS status FROM absensi WHERE waktu_pulang IS NOT NULL\n"
            ."ORDER BY waktu DESC LIMIT 10";
        $result = $conn->query($sql);
        $output = "";
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $status = isset($row['status']) && $row['status'] !== null ? strtolower($row['status']) : '-';
                $badgeClass = 'badge';
                if ($status === 'datang') $badgeClass .= ' b-in';
                elseif ($status === 'terlambat') $badgeClass .= ' b-late';
                elseif ($status === 'pulang') $badgeClass .= ' b-out';
                elseif ($status === 'pulang lebih awal') $badgeClass .= ' b-early';
                $output .= "<div style='padding:10px 0;border-bottom:1px solid #223'>"
                    ."<div style='font-weight:600'>".htmlspecialchars($row['nama'])."</div>"
                    ."<div style='font-size:12px;color:#8b97a7'>".htmlspecialchars($row['waktu'])." · <span class='".$badgeClass."'>".htmlspecialchars($status)."</span></div>"
                    ."</div>";
            }
        } else {
            $output = "<div>Belum ada data absensi.</div>";
        }
        echo $output;
        $conn->close();
    }
}
