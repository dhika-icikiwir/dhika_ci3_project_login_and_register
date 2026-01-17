<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login page</title>
</head>
<body>
    <form action="<?= base_url('login/process') ?>" method="post">
        <label>email: </label>
        <input type="text" name="email" placeholder="email"><br><br>
        <label>password: </label>
        <input type="password" name="password" placeholder="Password"><br><br> 

        <button type="submit">login</button>
    </form>
</body>
</html>