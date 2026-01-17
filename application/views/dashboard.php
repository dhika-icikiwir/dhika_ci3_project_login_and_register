<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>dashboard page</title>
</head>
<body>
    <h1>selamat datang <?= $this->session->userdata('nama') ?> di halaman dashboard!</h1>
    
    <form action="<?= base_url('logout') ?>" method="post">
        <button type="submit">logout</button>
    </form>
</body>
</html>
