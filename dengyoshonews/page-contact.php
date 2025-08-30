<?php include_once "_config/nav.php" ?>
<!doctype html>
<html lang="ja">
<head>
<?php echo $HTML['pageGoogleA']; ?>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width">
<title>お問い合わせ｜<?php echo $HTML['pageTitle']; ?></title>
<?php echo $HTML['pageHeaderMeta']; ?>
<?php echo $HTML['pageHeaderJsCss']; ?>
<link rel="stylesheet" type="text/css" href="/css/form.css">
<link rel="stylesheet" type="text/css" href="/css/contact.css">
<?php wp_head(); ?>
</head>
<body>
<?php echo $HTML['pageGoogleC']; ?>
<div class="wrapper">
	<?php echo $HTML['pageHeader']; ?>
	<main id="pageMain">
		<div class="mainv">
			<h1 class="mainv_ttl"><span class="font_en">CONTACT</span>お問い合わせ</h1>
		</div>
		<div class="mainWidth contact">
			<div class="mainInner contact_inner">

				<p class="form_mes">この度は株式会社小松電業所に<br class="sp-inline">ご興味をお持ちいただきまして、<br class="sp-inline">まことにありがとうございます。<br>お問い合わせをご希望される方は<br class="sp-inline">お手数ですが、以下の項目を<br class="sp-inline">記述いただきますようお願いします。<br><span class="come">※すべての項目をご記入ください</span></p>
				<div class="form">
					<?php echo do_shortcode( '[contact-form-7 id="42" title="お問い合わせ"]' ); ?>
				</div>			
			</div>
		</div>
	</main>
	<?php echo $HTML['pageFooter']; ?>
</div>
<?php echo $HTML['pageFooterJs']; ?>
<!-- <script src="js/news.js"></script> -->
<?php wp_footer(); ?>
<script>
$(function() {
	$(".newslist_ul").each(function () {
		var rep = 0;
		$(this).children().each(function(){
			var itemHeight = $(this).height();
			if(itemHeight > rep){
				rep = itemHeight;
			};
			$(this).children().css({height:(rep)});
		});
	});
});
</script>
</body>
</html>
