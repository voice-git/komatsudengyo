<?php include_once "_config/nav.php" ?>
<!doctype html>
<html lang="ja">
<head>
<?php echo $HTML['pageGoogleA']; ?>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width">
<title>採用理念｜採用情報｜<?php echo $HTML['pageTitle']; ?></title>
<?php echo $HTML['pageHeaderJsCss']; ?>
<link rel="stylesheet" type="text/css" href="/css/recruit.css">
<link rel="stylesheet" type="text/css" href="/css/statement.css">
<?php wp_head(); ?>
</head>
<body>
<?php echo $HTML['pageGoogleC']; ?>
<div class="wrapper">
	<?php echo $HTML['pageHeader']; ?>
	<main id="pageMain">
		<div class="mainv">
			<h1 class="mainv_ttl"><span class="font_en">RECRUIT</span>採用情報</h1>
		</div>

		<span class="recruiting_mainv"></span>

		<div class="mainWidth recruiting">
			<div class="mainInner recruiting_inner">
				<h2 class="ttl01"><span class="font_en">RECRUITING STATEMENT</span>採用理念</h2>

				<p class="recruiting_ttl">お互いに納得して、<br class="sp-inline">入社を決められるように</p>
				<p class="recruiting_ttl2">小松電業所 採用テーマ“<span>相互理解</span>”</p>

				<p class="recruiting_mes">小松電業所での仕事は幅広く、さまざまな専門知識やスキルを持った社員が活躍しています。<br>
					だからこそ皆さんには選考を通じて仕事内容や働く環境などをしっかりと理解し、よく考え、最後は自ら納得のいく決断をしていただきたいと思っています。そのためにも、まずは会社を見て会社の雰囲気やどんな働き方ができるのかをご自身で確認してみてください。<br>
					その上でどんな仕事がご自身に合っているのか、どんなキャリアを作っていけるのかなど、疑問や不安について何でも私たちにご相談ください。あなたの可能性を一緒に広げていきましょう。</p>


				<figure class="recruiting_img"><img src="/img/recruit/statement/img01.jpg" alt=""></figure>
					

			</div>
		</div>
		<div class="mainWidth three">
			<div class="mainInner three_inner">
				<h2 class="ttl01"><span class="font_en">THREE PROMISE</span>採用に関する3つのお約束</h2>

				<div class="three_box">
					<p class="three_no font_en"><span>PROMISE 01</span></p>
					<div class="three_main">
						<h3 class="three_ttl">おひとりおひとりと<br class="sp-inline">じっくり向き合います</h3>
						<p class="three_mes">中小企業だからこそできる、一人ひとりの応募者に合わせた選考を行います。<br class="sp-none">企業と応募者は双方が選び選ばれる対等な関係であると考え、<br class="sp-none">未来のビジネスパートナーたちとじっくり向き合います。</p>
					</div>

				</div>

				<div class="three_box">
					<p class="three_no font_en"><span>PROMISE 02</span></p>
					<div class="three_main">
						<h3 class="three_ttl">多様性を重視します</h3>
						<p class="three_mes">性別、国籍、学歴不問。既卒者、就業経験のある方も採用対象とします。<br class="sp-none">それぞれの個性が互いに作用し合う、多様性の高い組織を目指しています。</p>
					</div>

				</div>
				<div class="three_box">
					<p class="three_no font_en"><span>PROMISE 03</span></p>
					<div class="three_main">
						<h3 class="three_ttl">情報を開示します</h3>
						<p class="three_mes">応募者と自社の相互理解およびマッチングを促進するための情報を、臆することなく開示します。<br class="sp-none">組織にフィットし、活躍できる人との、互いに幸せな出会いを目指します。</p>
					</div>

				</div>
			</div>
		</div>

	<?php include_once "recruit/_recruit_nav.php" ?>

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
