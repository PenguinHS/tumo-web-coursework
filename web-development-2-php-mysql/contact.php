<!DOCTYPE html>
<html>
<head>
    <title>Contact</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Young+Serif&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="main">
    <?php include('header.php');?>

        <div class="content">
            <div class="dzax">
                <form>
                    <div>
                        <label class="entavernagir">Your name:</label>
                    </div>

                    <input class="dasht" type="text" placeholder="User name"><br>
                    <div>
                        <label class="entavernagir">Your password:</label>
                    </div>

                    <input class="dasht" type="password" placeholder="Password"><br>
                    <div>
                        <label class="entavernagir">Your number:</label>
                    </div>

                    <input class="dasht" type="number" placeholder="+374"><br>
                    <div>
                        <label class="entavernagir">Your email:</label>
                    </div>

                    <input class="dasht" type="email" placeholder="Email"><br>
                    <div>
                        <label class="entavernagir">Your birthday:</label>
                    </div>
                    <input type="date">

                    <div>
                        <label class="entavernagir">Your gender:</label>
                    </div>
                    <label class="entavernagir">Male</label>
                    <input type="radio" name="gender"><br>

                    <label class="entavernagir">Female</label>
                    <input type="radio" name="gender"><br>
                    <div>
                        <label class="entavernagir">Country:</label>
                    </div>
                    <select>
                        <option value="">Armenia</option>
                        <option value="">France</option>
                        <option value="">USA</option>
                        <option value="">UK</option>
                        <option value="">Russia</option>
                        <option value="">Italy</option>
                        <option value="">Germany</option>
                        <option value="">Other</option>
                    </select><br>

                    <textarea class="bac_text"></textarea><br>

                    <input class="sumbit" type="submit" value="Login"><br>
                </form>
            </div>
            <div class="aj">
                <iframe class="map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d16482.20673841928!2d45.121308695172004!3d40.29187611407767!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x40400ece6990dc41%3A0x11f82b6bce46e2c5!2z0KHQsNGA0YPRhdCw0L0!5e1!3m2!1sru!2sam!4v1698074466433!5m2!1sru!2sam" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>

        <?php include('footer.php');?>
</div>
</body>
</html>