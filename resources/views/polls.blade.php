<!DOCTYPE html>
<html>
<head>
    <title>Polls</title>
</head>
<body>

<h1>Available Polls</h1>

<h3>Which framework do you like?</h3>

<form method="POST" action="/vote">
    @csrf

    <input type="radio" name="option" value="Laravel"> Laravel <br>
    <input type="radio" name="option" value="React"> React <br>
    <input type="radio" name="option" value="Vue"> Vue <br>

    <button type="submit">Vote</button>
</form>

</body>
</html>