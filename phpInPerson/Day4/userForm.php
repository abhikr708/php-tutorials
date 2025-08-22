<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="sql_operations.php" method="POST">
    First Name: <input type="text" name="first_name"><br>
    Last Name: <input type="text" name="last_name"><br>
    E-mail: <input type="text" name="email"><br>
    Phone: <input type="number" name="phone"><br>
    <br>
    Gender: 
    <input type="radio" name="gender" id="male" value="male">
    <label for="male">male</label>
    <input type="radio" name="gender" id="female" value="female">
    <label for="female">female</label>
    <br>
    <input type="submit">
    </form>
</body>
</html>