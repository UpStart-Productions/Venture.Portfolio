<html>
	<head>
		<title>Welcome</title>
	</head>
	<body>
  	<p>Hi <?=$user['UsersFirstName']?>,</p>
  	
  	<p><?=$sender['UsersFirstName']?> has invited you to the <?=$account['AccountsDisplayName']?> Portfolio account.</p>
  	
  	<p>Please <a href="<?=url('')?>">click here</a> to visit.</p>
  	
  	<p>Sincerly,</p>
  	<p>Your Portfolio Admin</p>
  	
	</body>
</html>
