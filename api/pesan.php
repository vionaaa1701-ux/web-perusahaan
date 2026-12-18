<?php
require_once __DIR__ . "/../config/auth.php";
require_once __DIR__ . "/../config/koneksi.php";

header("Content-Type: application/json; charset=utf-8");

if (!is_logged_in()) {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "Silakan login terlebih dahulu."]);
    exit;
}

$method = $_SERVER["REQUEST_METHOD"];
$user = current_user();

if ($method === "GET") {
    $q = trim($_GET["q"] ?? "");
    $sql = "SELECT id, nama_lengkap, email, no_hp, keperluan, pesan, dibuat_pada FROM pesan_kontak";
    $params = [];
    $types = "";

    if ($q !== "") {
        $sql .= " WHERE nama_lengkap LIKE ? OR email LIKE ? OR no_hp LIKE ? OR keperluan LIKE ? OR pesan LIKE ?";
        $like = "%" . $q . "%";
        $params = [$like, $like, $like, $like, $like];
        $types = "sssss";
    }

    $sql .= " ORDER BY id DESC";
    $stmt = mysqli_prepare($conn, $sql);
    if ($q !== "") {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $data = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $data[] = $row;
    }

    echo json_encode(["status" => "ok", "data" => $data]);
    exit;
}

if ($user["role"] !== "admin") {
    http_response_code(403);
    echo json_encode(["status" => "error", "message" => "Akses ditolak. Khusus role admin."]);
    exit;
}

if ($method === "POST") {
    $nama = trim($_POST["nama_lengkap"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $noHp = trim($_POST["no_hp"] ?? "");
    $keperluan = trim($_POST["keperluan"] ?? "");
    $pesan = trim($_POST["pesan"] ?? "");

    if ($nama === "" || $email === "" || $keperluan === "" || $pesan === "") {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Field wajib tidak boleh kosong."]);
        exit;
    }

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO pesan_kontak (nama_lengkap, email, no_hp, keperluan, pesan) VALUES (?, ?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "sssss", $nama, $email, $noHp, $keperluan, $pesan);
    mysqli_stmt_execute($stmt);

    echo json_encode(["status" => "ok", "id" => mysqli_insert_id($conn)]);
    exit;
}

if ($method === "DELETE") {
    $id = (int) ($_GET["id"] ?? 0);
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "ID tidak valid."]);
        exit;
    }

    $stmt = mysqli_prepare($conn, "DELETE FROM pesan_kontak WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    echo json_encode(["status" => "ok", "deleted" => mysqli_stmt_affected_rows($stmt) > 0]);
    exit;
}

http_response_code(405);
echo json_encode(["status" => "error", "message" => "Method tidak diizinkan."]);