<html>
	<head>
		<title>New message</title>
	</head>
	<body>
  	<p>Hello <?=$user['UsersFirstName']?>,</p>

  	<p><?=$sender['UsersName']?> sent you a message.</p>
    <hr />

  	<p><?=$message_text?></p>

	</body>
</html>
