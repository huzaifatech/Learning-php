<!DOCTYPE html>
<html>
<head>
    <title>MY HTML Website</title>
    <meta charset="UTF-8">
</head>
<body>
    <form action="process_form.php" method="post">
        <input name="username"><hr>
        <input name="password" type="password"><hr>
        <input name="checkbox" type="checkbox" value="yes"><hr>
        <textarea name="textarea" rows="1" cols="21"></textarea><hr>
        <select name="select"><hr>
            <optgroup label="Mobile">
                <option value="Apple">Apple<option>
                <option value="Android">Android<option>
                <option value="Oppo">Oppo<option>
            </optgroup>
            <optgroup label="PC">
                <option value="Windows" selected>Windows<option>
                <option value="Linux">Linux<option>
                <option value="Ubuntu">Ubuntu<option>
            </optgroup>
        <select><hr>
            
        <button>Send<button>
    </form> 
</body>
</html>