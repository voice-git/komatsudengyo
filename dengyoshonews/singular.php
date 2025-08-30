<?php include_once "_config/nav.php" ?>
<!doctype html>
<html lang="ja">
<head>
<?php echo $HTML['pageGoogleA']; ?>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width">
<title>マイナビインターンシップフェアに参加しました｜ニュース｜<?php echo $HTML['pageTitle']; ?></title>
<?php echo $HTML['pageHeaderMeta']; ?>
<?php echo $HTML['pageHeaderJsCss']; ?>
<link rel="stylesheet" type="text/css" href="/css/news.css">
<?php wp_head(); ?>
</head>
<body>
<?php echo $HTML['pageGoogleC']; ?>
<div class="wrapper">
	<?php echo $HTML['pageHeader']; ?>
	<main id="pageMain">
		<div class="mainv">
			<p class="mainv_ttl"><span class="font_en">DENGYO NEWS</span>ニュース</p>
		</div>

		<div class="blog">
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
			<div class="entry">
				<p class="entry_date"><?php the_time('Y.m.d'); ?></p>
				<h1 class="entry_ttl"><?php the_title(); ?></h1>
				<?php 
					$category2 = get_the_category();
					$cat_name2 = $category2[0]->cat_name;
				?>
				<p class="entry_cat"><span><?php echo $cat_name2; ?></span></p>
				<div class="entry_body">
					<?php the_content(); ?>
				</div>

				<div class="font_en">
					<div class='wp-pagenavi'>
						<?php if (get_previous_post()):?>
							<?php previous_post_link('%link','PREV'); ?>
						<?php endif; ?>
						<?php if (get_next_post()):?>
							<?php next_post_link('%link','NEXT'); ?>
						<?php endif; ?>
					</div>
					<!--pagevavi-->
<!--
					<div class='wp-pagenavi'>
						<a class="previouspostslink" href="#">PREV</a>
						<a class="nextpostslink" href="#">NEXT</a>
					</div>
-->
					<!--/pagevavi-->
				</div>
<?php endwhile; endif; ?>

			</div>
			<div class="said">
				<p class="said_mes">小松電業所の企業情報、採用情報、<br class="sp-inline">社内行事などの最新情報を配信中。</p>

				<div class="said_box">
					<h2 class="said_ttl"><span class="said_ttl_txt"><span class="font_en">LATEST ARTICLE</span>最新記事</span></h2>
					<ul class="said_list1">
						<?php 
							$args = array( 'post_type' => 'post' );
							$the_query = new WP_Query($args);
							if($the_query->have_posts()): while ($the_query->have_posts()): $the_query->the_post();
							$category = get_the_category();
							$cat_name = $category[0]->cat_name;
						 ?>
						<li><a href="<?php the_permalink(); ?>"><?php the_time('Y.m.d'); ?>／<?php echo $cat_name; ?><br><?php the_title(); ?></a></li>
						<?php endwhile;endif;wp_reset_postdata(); ?>
					</ul>
				</div>

				<div class="said_box">
					<h2 class="said_ttl"><span class="said_ttl_txt"><span class="font_en">CATEGORY</span>カテゴリー</span></h2>
					<ul class="said_list1">
						<?php $count_posts = wp_count_posts();$posts = $count_posts->publish; ?>
						<li><a href="/news/">すべて(<?php echo $posts; ?>)</a></li>
						<?php
							$categories = get_categories('parent=0');
							foreach($categories as $val){
								$cat_link = get_category_link($val->cat_ID);
								$cat_slug = $val->slug;
								echo '<li><a href="' .$cat_link. '">' .$val->name.'('.$val->count. ')</a></li>';
							}
						?>
					</ul>
				</div>

				<div class="said_box">
					<h2 class="said_ttl"><span class="said_ttl_txt"><span class="font_en">ARCHIVE</span>アーカイブ</span></h2>

				<?php
				$year_prev = null;
				$months = $wpdb->get_results("SELECT DISTINCT MONTH( post_date ) AS month ,
					YEAR( post_date ) AS year,
					COUNT( id ) as post_count FROM $wpdb->posts
					WHERE post_status = 'publish' and post_date <= now( )
					and post_type = 'post'
					GROUP BY month , year
					ORDER BY post_date DESC");
				foreach($months as $month) :
					$year_current = $month->year;
					if ($year_current != $year_prev){
					if ($year_prev != null){?>
				</ul>
			</div>
			<!-- archive-list -->
			<?php } ?>
			<div class="archive-list">
				<ul class="said_list2">
					<li>
						<p class="said_list2_y"><?php echo $month->year; ?></p>
						<?php } ?>
						<a href="<?php bloginfo('url') ?>?m=<?php echo $month->year; ?><?php echo date("m", mktime(0, 0, 0, $month->month, 1, $month->year)) ?>/">
							<?php echo date("n", mktime(0, 0, 0, $month->month, 1, $month->year)) ?>月
							(<?php echo $month->post_count; ?>)
						</a>
					<?php $year_prev = $year_current;
					endforeach; ?>
					</li>
				</ul>
			</div>
			<!-- archive-list -->

				</div>

			</div>
		</div>


	</main>
	<?php echo $HTML['pageFooter']; ?>
</div>
<?php echo $HTML['pageFooterJs']; ?>
<!-- <script src="js/news.js"></script> -->
<?php wp_footer(); ?>
</body>
</html>
