<?php
// INI ADALAH ISI LENGKAP FILE: app/views/templates/header.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data['title'] . ' | ' . SITENAME; ?></title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #4a69bd; /* Biru yang lebih bagus */
            --secondary-color: #636e72;
            --bg-color: #f5f7fa; /* Latar belakang agak abu-abu */
            --card-bg: #ffffff;
            --text-color: #333;
            --success-color: #20bf6b;
            --danger-color: #eb3b5a;
            --warning-color: #f7b731;
            --border-color: #dfe4ea;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            --shadow-hover: 0 6px 16px rgba(0, 0, 0, 0.1);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body { 
            font-family: 'Poppins', Arial, sans-serif; /* 1. Pakai Font Poppins */
            background-color: var(--bg-color); 
            color: var(--text-color);
            line-height: 1.6;
        }
        
        /* 3. Container dibuat lebih rapi */
        .container { 
            width: 95%; 
            max-width: 1200px; /* Batas lebar maks */
            margin: 20px auto; 
            padding: 0 15px;
        }
        
        /* Navigasi */
        nav { 
            background: var(--card-bg); 
            color: var(--text-color); 
            padding: 15px 0;
            box-shadow: var(--shadow); /* Kasih shadow */
            border-bottom: 1px solid var(--border-color);
            margin-bottom: 30px;
        }
        nav .container { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin: 0 auto;
        }
        nav a { 
            color: var(--secondary-color); 
            text-decoration: none; 
            padding: 8px 12px;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease; /* 4. Efek transisi */
        }
        nav a:hover { 
            background: var(--bg-color);
            color: var(--primary-color);
        }
        nav .nav-links { display: flex; align-items: center; }
        nav .nav-links a { margin-left: 10px; }
        nav .nav-links a.brand { 
            font-size: 1.5em; 
            font-weight: 700; 
            margin-left: 0;
            color: var(--primary-color); /* Warna brand */
        }
        nav .nav-links a.brand:hover {
            background: none;
        }

        /* 3. Card (Kartu) */
        .card { 
            background: var(--card-bg); 
            padding: 25px; 
            border-radius: 10px; /* Sudut lebih bulat */
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
        }
        .card:hover {
            box-shadow: var(--shadow-hover); /* Efek shadow saat di-hover */
        }
        h2 {
            margin-bottom: 20px;
            color: var(--primary-color);
            font-weight: 600;
        }

        /* 3. Tabel */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
            background: var(--card-bg); 
        }
        th, td { 
            border: 1px solid var(--border-color); 
            padding: 12px 15px; 
            text-align: left; 
            vertical-align: middle;
        }
        th { 
            background: var(--bg-color); 
            font-weight: 600;
            color: var(--secondary-color);
        }
        tr:nth-child(even) {
            background-color: var(--bg-color);
        }
        tr:hover {
            background-color: #e9ecef;
        }

        /* 4. Tombol (Button) */
        .btn { 
            display: inline-block; 
            padding: 10px 18px; 
            background: var(--primary-color); 
            color: #fff; 
            text-decoration: none; 
            border-radius: 6px; 
            border: none; 
            cursor: pointer;
            font-weight: 500;
            font-family: 'Poppins', sans-serif; /* Samakan font */
            transition: all 0.3s ease;
        }
        .btn:hover {
            opacity: 0.85;
            transform: translateY(-2px); /* Efek sedikit terangkat */
        }
        .btn-success { background: var(--success-color); }
        .btn-danger { background: var(--danger-color); }
        .btn-warning { background: var(--warning-color); color: #fff; }
        
        /* Link yang dibuat seperti tombol */
        a.btn {
            color: #fff !important; /* Paksa warna teks jadi putih */
        }
        a.btn:hover {
            background: var(--primary-color); /* Jaga warna hover */
            color: #fff !important;
            opacity: 0.85;
        }
        a.btn-warning { color: #fff !important; }
        a.btn-warning:hover { background: var(--warning-color); color: #fff !important; }

        form {
            max-width: 700px; /* Batasi lebar form */
        }
        form div { margin-bottom: 15px; }
        form label { 
            display: block; 
            margin-bottom: 8px; 
            font-weight: 500; 
            color: var(--secondary-color);
        }
        form input[type="text"], 
        form input[type="date"], 
        form input[type="tel"], 
        form select {
            width: 100%; 
            padding: 12px; 
            box-sizing: border-box; 
            border: 1px solid var(--border-color); 
            border-radius: 6px;
            font-family: 'Poppins', sans-serif;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        form input:focus, form select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(74, 105, 189, 0.2);
        }
        
        .text-danger { 
            color: var(--danger-color); 
            font-size: 0.9em; 
            margin-top: 5px;
            display: block;
        }

        /* Footer */
        footer { 
            text-align: center; 
            padding: 30px; 
            margin-top: 40px; 
            background: #343a40; 
            color: #fff; 
            font-size: 0.9em;
        }
    </style>
</head>
<body>

<nav>
    <div class="container">
        <div class="nav-links">
            <a href="<?php echo URLROOT; ?>" class="brand"><?php echo SITENAME; ?></a>
            <a href="<?php echo URLROOT; ?>/projects">Kelola Proyek</a>
            <a href="<?php echo URLROOT; ?>/klien">Kelola Klien</a>
        </div>
        
        <a href="<?php echo URLROOT; ?>/projects/create" class="btn btn-success">Tambah Proyek Baru</a>
    </div>
</nav>

<div class="container">