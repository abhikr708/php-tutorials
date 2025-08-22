
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="save.php" method="POST">
    Name: <input type="text" name="name"><br>
    E-mail: <input type="text" name="email"><br>
    Role: <input type="text" name="role"><br>
    Skills: <Select name="skill">
        <option value="Python">Python</option>
        <option value="PHP">PHP</option>
        <option value="JavaScript">JavaScript</option>
    </Select>
    <br>
    Gender: 
    <input type="radio" name="gender" id="male" value="male">
    <label for="male">male</label>
    <input type="radio" name="gender" id="female" value="female">
    <label for="female">female</label>
    <br>

    Preferred Locations:
    <div>   
        <input type="checkbox" name="location[]" value="Noida" id="location">
        <label for="location">Noida</label>
        <input type="checkbox" name="location[]" value="Gurugram" id="location">
        <label for="location">Gurugram</label>
        <input type="checkbox" name="location[]" value="Pune" id="location">
        <label for="location">Pune</label>
        <input type="checkbox" name="location[]" value="Indore" id="location">
        <label for="location">Indore</label>
    </div>
    <input type="submit">
    </form>
</body>
</html>