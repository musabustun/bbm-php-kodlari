<html>
<head>
</head>
<body>
<form  name="form1" method="post" action="gonder_post.php">
    <input type="text" name="kuladi"/>
    <input type="password" name="sifre" />
    <input type="submit" name="gonder" value="gonder" />
</form>
<br />
<?php if (isset($_POST["kuladi"])) { ?>
Kullanıcı Adın: <?php echo htmlspecialchars($_POST["kuladi"]); ?>!<br />
Şifren: <?php echo htmlspecialchars($_POST["sifre"] ?? ""); ?>
<?php } ?>

</body>
</html>
