<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>register page</title>
</head>
<body>
    <form action="<?= base_url('register/insert') ?>" method="post">
        <label>nama</label><br>
        <input name="nama" type="text"><br><br>
        <label>email</label><br>
        <input name="email" type="text"><br><br>
        <label>password</label><br>
        <input name="password" type="password"><br><br>
        <button type="submit">register </button>
    </form>
</body>
</html>