<!DOCTYPE html>
<html>
<head>
	<title>Single</title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Young+Serif&display=swap" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="main">
        <?php include('header.php');?>
         <div class = "container">
            <form action="">
                <p>
                    <label for="">Name: </label>
                    <input type="text" name="name" placeholder="Name">
                </p>
                <p>
                    <label for="">Image: </label>
                    <input type="text" name="image" placeholder="Image">
                </p>
                <p>
                    <textarea name="info" id="" cols="30" rows="10" placeholder="Info"></textarea>
                </p>
                <p>
                    <input type="submit" value="Submit">
                </p>
            </form>
        </div>
        <?php include('footer.php');?>
    </div> 
</body>
</html>