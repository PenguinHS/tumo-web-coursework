<?php
	$id = $_GET['id'];
	$connection = mysqli_connect('localhost', 'root', 'root', 'hrant_safaryan_final');
	mysqli_set_charset($connection, 'utf8');

	$sql = "SELECT * FROM `products` WHERE `id` = $id";
	$res = mysqli_query($connection, $sql);
	$result = mysqli_fetch_assoc($res);

	mysqli_close($connection);
?>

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
		<div class="content">
			<div class="picture">
				<img class="single-nkar" src="<?php echo $result['image']; ?>">
			</div>
				<div class="aj">
				<h1 class="Vernagir"><?php echo $result['name']; ?></h1>
				<p class="about"><?php echo $result['info']; ?></p>
				<a class="product_link" href="https://www.apple.com/">Buy now</a>
			</div>
		</div>
		<?php include('footer.php');?>
    </div>
    
    
</body>
</html>