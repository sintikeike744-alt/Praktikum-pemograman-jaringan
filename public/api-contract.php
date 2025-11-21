<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kontrak API v1 PHP Native</title>
<style>
    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        background: #f4f6f9;
        margin: 40px;
        color: #222;
        font-size: 13px;
    }
    h1 {
        text-align: center;
        color: #d32f2f;
        margin-bottom: 25px;
        font-size: 24px;
        letter-spacing: 0.5px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        border-radius: 10px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        table-layout: fixed; /* ini kunci agar kolom sama lebar */
    }
    th, td {
        padding: 10px 14px;
        border: 1px solid #ddd;
        vertical-align: top;
        word-wrap: break-word;
    }
    th {
        background: #d32f2f;
        color: #fff;
        text-align: left;
        font-weight: 600;
        white-space: nowrap;
    }
    tr:nth-child(even) {
        background: #fafafa;
    }
    tr:hover {
        background: #fff3f3;
    }
    code {
        background: #eef;
        padding: 2px 4px;
        border-radius: 4px;
        font-family: Consolas, monospace;
        font-size: 12px;
    }
    pre {
        margin: 0;
        font-size: 12px;
        white-space: pre-wrap;
        word-wrap: break-word;
    }
    th:nth-child(1) { width: 13%; }  /* Endpoint */
    th:nth-child(2) { width: 7%; }   /* Method */
    th:nth-child(3) { width: 12%; }  /* Auth */
    th:nth-child(4) { width: 22%; }  /* Deskripsi */
    th:nth-child(5), th:nth-child(6) { width: 23%; } /* Request & Response sama */
    .footer {
        text-align: center;
        margin-top: 25px;
        color: #666;
        font-size: 12px;
    }
</style>
</head>
<body>

<h1>Kontrak API v1 - PHP Native </h1>

<table>
    <thead>
        <tr>
            <th>Endpoint</th>
            <th>Method</th>
            <th>Auth</th>
            <th>Deskripsi</th>
            <th>Request</th>
            <th>Response</th>
        </tr>
    </thead>
    <tbody>
<?php
$contracts = 
    $apiContracts = [
    [
        "Endpoint"  => "/api/v1/version",
        "Method"    => "GET",
        "Auth"      => "-",
        "Deskripsi" => "Menampilkan versi API yang sedang digunakan.",
        "Request"   => "-",
        "Response"  => "{ 'version': 'v1.0.0' }"
    ],
    [
        "Endpoint"  => "/api/v1/contract",
        "Method"    => "GET",
        "Auth"      => "-",
        "Deskripsi" => "Menampilkan dokumentasi atau kontrak API v1.",
        "Request"   => "-",
        "Response"  => "{ 'message': 'Kontrak API v1 - PHP Native' }"
    ],
    [
        "Endpoint"  => "/api/v1/health",
        "Method"    => "GET",
        "Auth"      => "-",
        "Deskripsi" => "Cek status API apakah sedang aktif atau tidak.",
        "Request"   => "-",
        "Response"  => "{ 'status': 'ok' }"
    ],
    [
        "Endpoint"  => "/api/v1/auth/login",
        "Method"    => "POST",
        "Auth"      => "-",
        "Deskripsi" => "Login user dan menghasilkan token JWT untuk autentikasi.",
        "Request"   => "{ 'email': 'user@mail.com', 'password': '123456' }",
        "Response"  => "{ 'success': true, 'token': 'xxxx.yyyy.zzzz' }"
    ],
    [
        "Endpoint"  => "/api/v1/users",
        "Method"    => "GET",
        "Auth"      => "Bearer token (admin)",
        "Deskripsi" => "Menampilkan semua user dengan pagination.",
        "Request"   => "?page=1&per_page=10",
        "Response"  => "{ 'data': [...], 'meta': {...} }"
    ],
    [
        "Endpoint"  => "/api/v1/users/{id}",
        "Method"    => "GET",
        "Auth"      => "Bearer token",
        "Deskripsi" => "Menampilkan detail user berdasarkan ID.",
        "Request"   => "-",
        "Response"  => "{ 'id': 1, 'name': 'Admin' }"
    ],
    [
        "Endpoint"  => "/api/v1/users",
        "Method"    => "POST",
        "Auth"      => "Bearer token (admin)",
        "Deskripsi" => "Menambah user baru.",
        "Request"   => "{ 'name': 'Putri ghelsia nova.p', 'email': 'ghelsiaputri@mail.com',
                        'password': '223611235', 'role': 'user' }",
        "Response"  => "{ 'id': 19, 'name': 'Putri ghelsia nova.p' }"
    ],
    [
        "Endpoint"  => "/api/v1/users/{id}",
        "Method"    => "PUT",
        "Auth"      => "Bearer token (admin)",
        "Deskripsi" => "Mengubah data user.",
        "Request"   => "{ 'name': 'Putri ghelsia nova.pasimbong 11', 'email': 'ghelsiaputri@mail.com',
                       'role': 'user' }",
        "Response"  => "{ 'id': 11, 'name': 'Putri ghelsia nova.pasimbong 2' }"
    ],
    [
        "Endpoint"  => "/api/v1/users/{id}",
        "Method"    => "DELETE",
        "Auth"      => "Bearer token (admin)",
        "Deskripsi" => "Menghapus user berdasarkan ID.",
        "Request"   => "-",
        "Response"  => "{ 'deleted': true }"
    ],
    [
        "Endpoint"  => "/api/v1/upload",
        "Method"    => "POST",
        "Auth"      => "Bearer token",
        "Deskripsi" => "Upload file (pdf/jpg/png) maksimal 2MB.",
        "Request"   => "form-data: file=@upload",
        "Response"  => "{ 'path': '/uploads/xxxx.png' }"
    ],
];


foreach ($contracts as $c): ?>
    <tr>
        <td><code><?= htmlspecialchars($c['Endpoint']) ?></code></td>
        <td><?= htmlspecialchars($c['Method']) ?></td>
        <td><?= htmlspecialchars($c['Auth']) ?></td>
        <td><?= htmlspecialchars($c['Deskripsi']) ?></td>
        <td><pre><?= htmlspecialchars($c['Request']) ?></pre></td>
        <td><pre><?= htmlspecialchars($c['Response']) ?></pre></td>
    </tr>
<?php endforeach; ?>
    </tbody>
</table>

<div class="footer">
    Versi API: <b>v1.0.0</b> | Dibuat oleh <b>Praktikum Pemrograman Jaringan</b> © <?= date('Y') ?>
</div>

</body>
</html>