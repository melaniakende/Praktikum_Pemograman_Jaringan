<?php
// file: public/api-contract.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>API Contract</title>
<style>
    body {
        font-family: "Segoe UI", Arial, sans-serif;
        margin: 20px auto;
        max-width: 1100px;
        color: #333;
        background-color: #fafafa;
    }
    h1 {
        text-align: center;
        font-size: 20px;
        margin-bottom: 20px;
        color: #222;
    }
    table {
        border-collapse: collapse;
        width: 100%;
        font-size: 11.5px;
        background-color: #fff;
        border-radius: 6px;
        overflow: hidden;
        box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    }
    th, td {
        border: 1px solid #ddd;
        padding: 5px 8px;
        text-align: left;
        vertical-align: top;
    }
    th {
        background-color: #f3f4f6;
        font-weight: 600;
    }
    code, pre {
        font-family: Consolas, monospace;
        background-color: #f8f8f8;
        padding: 2px 4px;
        border-radius: 3px;
    }
    pre {
        margin: 3px 0;
        white-space: pre-wrap;
        word-wrap: break-word;
        line-height: 1.3em;
    }
    .endpoint {
        color: #0056b3;
        font-weight: 600;
    }
    td pre {
        max-height: 80px;
        overflow-y: auto;
    }
</style>
</head>
<body>
<h1>📘 API Contract</h1>

<table>
<tr>
    <th>Endpoint</th>
    <th>M</th>
    <th>Auth</th>
    <th>Deskripsi</th>
    <th>Body</th>
    <th>Request</th>
    <th>Respon</th>
</tr>

<tr>
    <td><code class="endpoint">/api/v1/version</code></td>
    <td>GET</td>
    <td>-</td>
    <td>Menampilkan versi API dan framework.</td>
    <td>-</td>
    <td><pre>GET /api/v1/version</pre></td>
    <td><pre>{
"version":"1.0.0",
"framework":"PHP Native"
}</pre></td>
</tr>

<tr>
    <td><code>/api/v1/contract</code></td>
    <td>GET</td>
    <td>-</td>
    <td>Menampilkan dokumentasi API.</td>
    <td>-</td>
    <td><pre>GET /api/v1/contract</pre></td>
    <td><pre>{
"status":"ok",
"message":"API Contract endpoint"
}</pre></td>
</tr>

<tr>
    <td><code>/api/v1/health</code></td>
    <td>GET</td>
    <td>-</td>
    <td>Memeriksa status API.</td>
    <td>-</td>
    <td><pre>GET /api/v1/health</pre></td>
    <td><pre>{
"status":"healthy",
"uptime":"48h"
}</pre></td>
</tr>

<tr>
    <td><code>/api/v1/auth/login</code></td>
    <td>POST</td>
    <td>Bearer(admin)</td>
    <td>Login untuk token JWT.</td>
    <td>{ email, password }</td>
    <td><pre>{
"email":"admin@example.com",
"password":"123456"
}</pre></td>
    <td><pre>{
"token":"JWT_TOKEN",
"expires_in":3600
}</pre></td>
</tr>

<tr>
    <td><code>/api/v1/users</code></td>
    <td>GET</td>
    <td>Bearer</td>
    <td>List semua user.</td>
    <td>page, per_page</td>
    <td><pre>GET /api/v1/users?page=1</pre></td>
    <td><pre>{
"data":[...],
"meta":{"page":1,"total":50}
}</pre></td>
</tr>

<tr>
    <td><code>/api/v1/users/{id}</code></td>
    <td>GET</td>
    <td>Bearer</td>
    <td>Detail user.</td>
    <td>path: id</td>
    <td><pre>GET /api/v1/users/1</pre></td>
    <td><pre>{
"id":1,"name":"Melania",
"email":"melania@example.com"
}</pre></td>
</tr>

<tr>
    <td><code>/api/v1/users</code></td>
    <td>POST</td>
    <td>Bearer(admin)</td>
    <td>Tambah user baru.</td>
    <td>{ name, email, password, role }</td>
    <td><pre>{
"name":"Melania","email":"melania@example.com",
"password":"123456","role":"user"
}</pre></td>
    <td><pre>{
"success":true,"message":"User created"
}</pre></td>
</tr>

<tr>
    <td><code>/api/v1/users/{id}</code></td>
    <td>PUT</td>
    <td>Bearer(admin)</td>
    <td>Update data user.</td>
    <td>{ name, email, role }</td>
    <td><pre>{
"name":"Melania Updated",
"email":"melania@example.com",
"role":"admin"
}</pre></td>
    <td><pre>{
"success":true,"message":"User updated"
}</pre></td>
</tr>

<tr>
    <td><code>/api/v1/users/{id}</code></td>
    <td>DEL</td>
    <td>Bearer(admin)</td>
    <td>Hapus user by ID.</td>
    <td>path: id</td>
    <td><pre>DELETE /api/v1/users/1</pre></td>
    <td><pre>{
"success":true,"message":"User deleted"
}</pre></td>
</tr>

<tr>
    <td><code>/api/v1/upload</code></td>
    <td>POST</td>
    <td>Bearer</td>
    <td>Upload file ke server.</td>
    <td>file</td>
    <td><pre>multipart/form-data</pre></td>
    <td><pre>{
"success":true,
"file_url":"https://example.com/uploads/file.jpg"
}</pre></td>
</tr>
</table>
</body>
</html>
