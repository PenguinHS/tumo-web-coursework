<?php
	$connection = mysqli_connect('localhost', 'root', 'root', 'hrant_safaryan_final');
	mysqli_set_charset($connection, 'utf8');

	$sql = "SELECT * FROM `products`";
	$res = mysqli_query($connection, $sql);
	$result = mysqli_fetch_all($res, MYSQLI_ASSOC);

	mysqli_close($connection);
?>
<!DOCTYPE html>
<html>
<head>
	<title>Shop</title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Young+Serif&display=swap" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	<div class="main">
		<?php include('header.php');?>
			<div class="shop">
				<?php foreach($result as $a) { ?>
					<div class="Product">
						<img class="product_image" src="<?php echo $a['image']; ?>">
						<h4 class="product_title"><?php echo $a['name']; ?></h4>
						<p class="product_price"><?php echo $a['price']; ?>$</p>	
						<a class="product_link" href="single.php?id=<?php echo $a['id']; ?>">Buy now</a>
					</div>
				<?php } ?>
			</div>

			<?php include('footer.php');?>
	</div>
		
</body>
</html>