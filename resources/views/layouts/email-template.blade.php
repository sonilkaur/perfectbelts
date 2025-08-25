<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<style type="text/css">
	div#msgContainer
	{
		font-family:Verdana, Arial, Helvetica, sans-serif;
		font-size:12px;
		color:#000000;
		width:100%;
	}
	
	div#msgContainer a:link,div#msgContainer a:visited,div#msgContainer a:active
	{
		color:#0099CC;
		text-decoration:none;
		font-weight:bold;
	}
	
	div#msgContainer a:hover
	{
		color:#335566;
		text-decoration:underline;
		font-weight:bold;
	}
	
	div#msgContainer div#msgLogo
	{
		/*background-image:url(#ROOT#multimedias/images/header/logo.png);*/
		background-position:top left;
		background-repeat:no-repeat;
		width:100%;
		height:57px;
	}
	div#msgContainer div#msgContent
	{
		width:100%;
		float:left;
		padding-left:10px;
	}
	div#msgContainer div#msgContent span.msgContentHeading
	{
		width:100%;
		float:left;
		font-size:18px;
		font-weight:bold;
		color:#D60004;
		margin-bottom:10px;
	}
	
	div#msgContainer span.spanPoint
	{
		font-weight:bold;
	}
	
	div#msgContainer div#msgFooter
	{
		color:#3385AD;
		float:left;
		padding-top:10px;
	}
</style>
</head>
<body>
	<div id="msgContainer">
		<!--<div id="msgLogo">
		</div>-->
		<div id="msgContent">
		<br />Hi {!! $user->name !!},<br /><br />
Here is your one time password for reset new password.<br />
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>OTP : </td>
    <td>{!! $otp !!}</td>
  </tr>
</table>
<br />
<br />
Thank you,<br />
		</div>
		<div id="msgFooter">
			<hr>
			[ Note : This is an auto generated email, please don't reply to this email. ]
		</div>
	</div>
</body>
</html>
