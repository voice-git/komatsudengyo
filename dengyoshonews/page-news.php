<?php
/*
Template Name: ニュース
*/
?>
<?php include_once "_config/nav.php" ?>
<!doctype html>
<html lang="ja">

<head>
    <?php echo $HTML['pageGoogleA']; ?>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width">
    <title>ニュース｜<?php echo $HTML['pageTitle']; ?></title>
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
                <h1 class="mainv_ttl"><span class="font_en">DENGYO NEWS</span>ニュース</h1>
            </div>

            <div class="mainWidth hednews">
                <p class="hednews_mes">小松電業所の企業情報、採用情報、<br class="sp-inline">社内行事などの最新情報を配信中。</p>
            </div>

            <div class="newslist">
                <h2 class="ttl01"><span class="font_en">INDEX</span>ニュース一覧</h2>

                <div class="mainWidth newslist_tab">
                    <div class="mainInner newslist_tab_inner">
                        <?php
						$categories = get_categories('parent=0');
						?>
                        <a class="on" href="/news"><span class="font_en">ALL</span>すべて</a>
                        <a class="news" href="/news/category/news/"><span class="font_en">NEWS</span>お知らせ</a>
                        <?php $oyamacateg = get_posts('category=4');
						if ($oyamacateg) : ?>
                        <a class="oyama" href="/news/category/oyama/"><span class="font_en">OYAMA</span>小山工場</a>
                        <?php else : ?>
                        <a><span class="font_en">OYAMA</span>小山工場</a>
                        <?php endif; ?>
                        <?php $recruitcateg = get_posts('category=2');
						if ($recruitcateg) : ?>
                        <a class="recruit" href="/news/category/recruit/"><span class="font_en">RECRUIT</span>採用情報</a>
                        <?php else : ?>
                        <a><span class="font_en">RECRUIT</span>採用情報</a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mainWidth newslist_main">
                    <div class="mainInner newslist_main_inner">

                        <ul class="newslist_ul">
                            <?php
							$paged = get_query_var('paged') ? get_query_var('paged') : 1;
							$args = array('post_type' => 'post', 'posts_per_page' => 12, 'paged' => $paged,);
							$the_query = new WP_Query($args);
							if ($the_query->have_posts()) : while ($the_query->have_posts()) : $the_query->the_post();
							?>
                            <li><a href="<?php the_permalink(); ?>">
                                    <?php
											$days = 7;  // NEWマークを表示する日数
											$now = date_i18n('U');  // 今の時間
											$entry = get_the_time('U');  // 投稿日の時間
											$term = date('U', ($now - $entry)) / 86400;
											if ($days > $term) {
												echo '<span class="newslist_new">NEW</span>';
											}
											?>
                                    <div class="newslist_img"><span style="background-image: url(<?php if (has_post_thumbnail()) : echo get_thumb_img('medium');
																											else : ?>/common/img/blog_thumb.jpg<?php endif; ?>);"></span></div>
                                    <div class="newslist_data">
                                        <p class="newslist_data_hed">
                                            <?php
													$category = get_the_category();
													$cat_name = $category[0]->cat_name;
													?>
                                            <span class="newslist_cat"><?php echo $cat_name; ?></span>
                                            <span class="newslist_date"><?php the_time('Y.m.d'); ?></span>
                                        </p>
                                        <h3 class="newslist_ttl"><?php if (mb_strlen($post->post_title, 'UTF-8') > 25) {
																				$title = mb_substr($post->post_title, 0, 25, 'UTF-8');
																				echo $title . '…';
																			} else {
																				echo $post->post_title;
																			} ?></h3>
                                        <p class="newslist_mes"><?php $content = wp_strip_all_tags(get_the_content());
																		echo $content; ?></p>
                                    </div>
                                </a></li>
                            <?php endwhile; ?>
                        </ul>

                        <div class="font_en">
                            <div class="paging">
                                <div class="wp-pagenavi">
                                    <?php //ページリスト表示処理
									global $wp_rewrite;
									$paginate_base = get_pagenum_link(1);
									if (strpos($paginate_base, '?') || !$wp_rewrite->using_permalinks()) {
										$paginate_format = '';
										$paginate_base = add_query_arg('paged', '%#%');
									} else {
										$paginate_format = (substr($paginate_base, -1, 1) == '/' ? '' : '/') .
											user_trailingslashit('page/%#%/', 'paged');
										$paginate_base .= '%_%';
									}
									echo paginate_links(array(
										'base' => $paginate_base,
										'format' => $paginate_format,
										'total' => $the_query->max_num_pages,
										'mid_size' => 1,
										'current' => ($paged ? $paged : 1),
										'prev_text' => '<p class="previouspostslink">PREV</p>',
										'next_text' => '<p class="nextpostslink">NEXT</p>',
									)); ?>
                                </div>
                            </div>
                        </div>

                        <?php wp_reset_postdata(); ?>


                        <?php endif;
							wp_reset_query(); ?>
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
        $(".newslist_ul").each(function() {
            var rep = 0;
            $(this).children().each(function() {
                var itemHeight = $(this).height();
                if (itemHeight > rep) {
                    rep = itemHeight;
                };
                $(this).children().css({
                    height: (rep)
                });
            });
        });
        $(".page-numbers").addClass("smaller");
    });
    </script>
</body>

</html>