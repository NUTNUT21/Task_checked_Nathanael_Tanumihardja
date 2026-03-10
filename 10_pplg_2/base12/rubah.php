<?php 
include 'proses.php';

$query = "SELECT * FROM sayur WHERE id_sayur=" . cek_data("id");
$data = mysqli_query(db(), $query);
$x = mysqli_fetch_assoc($data);
?>
<html>
<head>
    <title>Document</title>
    <style>
        /* Reset dan Base Styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

/* Container Utama */
.container {
    background: white;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
    padding: 40px;
    width: 100%;
    max-width: 500px;
    position: relative;
    overflow: hidden;
}

/* Dekorasi Background */
.container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #4caf50, #8bc34a, #cddc39);
}

/* Heading Styles */
h1 {
    color: #2e7d32;
    font-size: 2rem;
    margin-bottom: 10px;
    text-align: center;
    font-weight: 700;
}

h2 {
    color: #66bb6a;
    font-size: 0.95rem;
    text-align: center;
    margin-bottom: 30px;
    font-weight: 400;
    font-style: italic;
}

/* Form Styles */
form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

label {
    color: #424242;
    font-weight: 600;
    font-size: 1.1rem;
    margin-bottom: 5px;
    display: block;
}

/* Input Styles */
input[type="text"] {
    width: 100%;
    padding: 15px 20px;
    border: 2px solid #e0e0e0;
    border-radius: 12px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background-color: #fafafa;
}

input[type="text"]:focus {
    outline: none;
    border-color: #4caf50;
    background-color: white;
    box-shadow: 0 0 0 4px rgba(76, 175, 80, 0.1);
}

input[type="text"]::placeholder {
    color: #9e9e9e;
    font-style: italic;
}

/* Submit Button */
input[type="submit"] {
    background: linear-gradient(135deg, #4caf50 0%, #45a049 100%);
    color: white;
    border: none;
    padding: 15px 30px;
    border-radius: 12px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-top: 10px;
}

input[type="submit"]:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(76, 175, 80, 0.3);
    background: linear-gradient(135deg, #45a049 0%, #388e3c 100%);
}

input[type="submit"]:active {
    transform: translateY(0);
}

/* Icon/Ilustrasi (Opsional) */
.vegetable-icon {
    text-align: center;
    font-size: 3rem;
    margin-bottom: 20px;
}

/* Responsive */
@media (max-width: 600px) {
    .container {
        padding: 30px 20px;
    }
    
    h1 {
        font-size: 1.5rem;
    }
    
    h2 {
        font-size: 0.9rem;
    }
}

/* Animasi */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.container {
    animation: fadeIn 0.6s ease-out;
}
    </style>
</head>
<body>
    <h1>Rubah Sayur</h1>
    <h2>Pastikan nama sayurnya benar</h2>

    <form action="" method="GET">
        <label>Rubah Sayur</label>
        <input type="hidden" name="id" value="<?= $x['id_sayur']; ?>">
        <input type="text" name="rubah_sayur" placeholder="<?= $x['nama']; ?>">
        <input type="submit" name="dor" value="rubah">
    </form>
</body>
</html>