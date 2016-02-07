<html>
	<head>
		<title>Welcome</title>
	</head>
	<body>
  	<p>Hi <?=$user['UsersFirstName']?>,</p>
  	
  	<p><?=$sender['UsersFirstName']?> has invited you to the <?=$account['AccountsDisplayName']?> Portfolio account.</p>
  	
  	<p>Please <a href="<?=url('set_password/' . md5($user['UsersPassword']))?>">click here</a> to finish your registration.</p>
  	
  	<p>Sincerly,</p>
  	<p>Your Portfolio Admin</p>
  	
	</body>
</html>
