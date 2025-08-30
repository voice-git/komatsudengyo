<?php $page = "home";
include_once "_config/nav.php" ?>
<!doctype html>
<html lang="ja">

<head>
    <?php echo $HTML['pageGoogleA']; ?>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width">
    <title><?php echo $HTML['pageTitle']; ?></title>
    <?php echo $HTML['pageHeaderJsCss']; ?>
    <link rel="stylesheet" type="text/css" href="css/home.css">
    <?php wp_head(); ?>
</head>

<body>
    <?php echo $HTML['pageGoogleC']; ?>
    <div class="wrapper">
        <?php echo $HTML['pageHeader']; ?>
        <main id="pageMain">
            <div class="content_box">
                <div class="content_list">
                    <section class="content_sec size100 topmessage">
                        <span class="topmessage_img"></span>
                        <a href="philosophy/" class="topmessage_main link01">
                            <p class="content_name">PHILOSOPHY</p>
                            <h2 class="content_ttl"><span class="font_en">TOP MESSAGE</span>トップメッセージ</h2>
                            <p class="topmessage_mes">成長が<br>未来をつくる。</p>
                        </a>
                    </section>

                    <section class="content_sec size100 topproducts">
                        <a href="about/products.php#item" class="topproducts_main link01">
                            <p class="content_name">ABOUT</p>
                            <h2 class="content_ttl"><span class="font_en">PRODUCTS</span>製品紹介</h2>
                            <p class="topproducts_mes">小松電業所で製造している<br>製品をご紹介。</p>
                        </a>
                        <ul class="topproducts_list">
                            <li class="topproducts_bg01"><a href="about/products.php">
                                    <p class="topproducts_list_txt"><span class="font_en">ENGINE HOOD</span>エンジンフード</p>
                                </a></li>
                            <li class="topproducts_bg02"><a href="about/products.php">
                                    <p class="topproducts_list_txt"><span class="font_en">SIDE COVER</span>サイドカバー</p>
                                </a></li>
                            <li class="topproducts_bg03"><a href="about/products.php">
                                    <p class="topproducts_list_txt"><span class="font_en">OPERATION UNIT</span>運転ユニット
                                    </p>
                                </a></li>
                            <li class="topproducts_bg04"><a href="about/products.php">
                                    <p class="topproducts_list_txt"><span class="font_en">FUEL TANK</span>燃料タンク</p>
                                </a></li>
                            <li class="topproducts_bg05"><a href="about/products.php">
                                    <p class="topproducts_list_txt"><span class="font_en">HYDRAULIC OIL
                                            TANK</span>作動油タンク</p>
                                </a></li>
                            <!--<li class="topproducts_bg06"><a href="about/products.php">
                                    <p class="topproducts_list_txt"><span class="font_en">CONTROL PANEL
                                        </span>制御盤</p>
                                </a></li>-->
                        </ul>
                    </section>
                    <section class="content_sec size100 topprocess">
                        <a href="about/products.php#flow" class="topprocess_main link01">
                            <p class="content_name">ABOUT</p>
                            <h2 class="content_ttl"><span class="font_en">PRODUCTION PROCESS</span>製造工程紹介</h2>

                            <figure class="topprocess_list2 sp-none"><img src="img/home/topprocess_icons.png" alt="">
                            </figure>
                            <figure class="topprocess_list2 sp-block"><img src="img/home/topprocess_icons_sp.png" alt=""></figure>



                            <p class="topprocess_mes">進化する技術と変わらない職人魂。当社の技能と技術を融合させた多工程一貫システムをご紹介。</p>
                        </a>
                    </section>
                </div>
                <div class="content_list">
                    <section class="content_sec size60 toprecruit bg01 bgcolor01"><a class="toprecruit_main link01" href="/recruit/statement.php">
                            <p class="content_name">RECRUIT</p>
                            <h2 class="content_ttl"><span class="font_en">RECRUITING<br>STATEMENT</span>採用理念</h2>
                            <p class="toprecruit_mes">安定を求めること、<br>チャレンジすること。</p>
                        </a></section>
                    <section class="content_sec size40 toprecruit bg02 bgcolor02"><a class="toprecruit_main link01" href="recruit/interview01.php">
                            <p class="content_name">RECRUIT</p>
                            <h2 class="content_ttl"><span class="font_en">INTERVIEW 01</span>社員紹介</h2>
                        </a>
                        <p class="toprecruit_mes">苦しみもがき続けたその汗は<br>いつか結果となり、自信となる。<br>答えのない問いを<br>今日も解き続ける。</p>
                    </section>
                </div>
                <div class="content_list right">
                    <section class="content_sec size60 toprecruit bg03 bgcolor01"><a class="toprecruit_main link01" href="recruit/posting.php">
                            <p class="content_name">RECRUIT</p>
                            <h2 class="content_ttl"><span class="font_en">PLACE OF ACTIVITY</span>活躍の場</h2>
                            <p class="toprecruit_mes">４つの職種フィールドと<br>ビジネスアスリートについて紹介します。</p>
                        </a></section>
                    <section class="content_sec size40 toprecruit bg04 bgcolor02"><a class="toprecruit_main link01" href="recruit/interview02.php">
                            <p class="content_name">RECRUIT</p>
                            <h2 class="content_ttl"><span class="font_en">INTERVIEW 02</span>社員紹介</h2>
                        </a>
                        <p class="toprecruit_mes">これまでの経験なんて<br>関係ない。<br>ただものづくりがしたいから。<br>ものづくりが好きだから。</p>
                    </section>
                </div>
                <div class="content_list">
                    <section class="content_sec size60 toprecruit bg05 bgcolor01"><a class="toprecruit_main link01" href="recruit/welfare.php">
                            <p class="content_name">RECRUIT</p>
                            <h2 class="content_ttl"><span class="font_en">WELFARE</span>働く環境/福利厚生</h2>
                        </a></section>
                    <section class="content_sec size40 toprecruit bg06 bgcolor02"><a class="toprecruit_main link01" href="recruit/interview03.php">
                            <p class="content_name">RECRUIT</p>
                            <h2 class="content_ttl"><span class="font_en">INTERVIEW 03</span>社員紹介</h2>
                        </a>
                        <p class="toprecruit_mes">気付くと見え方は変化する。<br>想いを共有できる職場環境を<br>創っていきたい。</p>
                    </section>
                </div>
                <div class="content_list right">
                    <section class="content_sec size60 toprecruit bg07 bgcolor01"><a class="toprecruit_main link01" href="recruit/dip.php">
                            <p class="content_name">RECRUIT</p>
                            <h2 class="content_ttl"><span class="font_en">DENGYO INTERNSHIP</span>インターンシップ</h2>
                            <p class="toprecruit_mes">小松電業所では独自のカリキュラムによる<br>インターンシップを行なっています。</p>
                        </a></section>
                    <section class="content_sec size40 toprecruit bg08 bgcolor02"><a class="toprecruit_main link01" href="recruit/interview04.php">
                            <p class="content_name">RECRUIT</p>
                            <h2 class="content_ttl"><span class="font_en">INTERVIEW 04</span>社員紹介</h2>
                        </a>
                        <p class="toprecruit_mes">バイオガールから<br>“アイアンガール”へ。<br>品質保証課検査班は、<br>会社の最後の砦！？</p>
                    </section>
                </div>
                <div class="content_list">
                    <section class="content_sec size50 toprecruit bg09 bgcolor01"><a class="toprecruit_main link01" href="recruit/flow.php">
                            <p class="content_name">RECRUIT</p>
                            <h2 class="content_ttl"><span class="font_en">EMPLOYMENT FLOW</span>採用の流れ</h2>
                            <p class="toprecruit_mes">一隅を照らす、<br>面接・面談によるマッチング。</p>
                        </a></section>
                    <section class="content_sec size50 toprecruit bg10 bgcolor01"><a class="toprecruit_main link01" href="recruit/information.php">
                            <p class="content_name">RECRUIT</p>
                            <h2 class="content_ttl"><span class="font_en">RECRUIT<br>INFORMATION</span>募集要項</h2>
                        </a>
                    </section>

                    <section class="content_sec size100 topnews">
                        <h2 class="topnews_ttl font_en">DENGYO NEWS</h2>
                        <ul class="topnews_list">
                            <?php
                            $args = array(
                                "posts_per_page" => 5
                            );
                            $the_query = new WP_Query($args);
                            if ($the_query->have_posts()) :
                                while ($the_query->have_posts()) : $the_query->the_post();
                            ?>
                                    <li><a href="<?php the_permalink(); ?>">
                                            <?php
                                            $days = 7;  // NEWマークを表示する日数
                                            $now = date_i18n('U');  // 今の時間
                                            $entry = get_the_time('U');  // 投稿日の時間
                                            $term = date('U', ($now - $entry)) / 86400;
                                            if ($days > $term) {
                                                echo '<span class="new">NEW</span>';
                                            }
                                            ?>
                                            <span class="date"><?php the_time('Y.m.d'); ?></span>
                                            <?php
                                            if (mb_strlen($post->post_title, 'UTF-8') > 25) {
                                                $title = mb_substr($post->post_title, 0, 25, 'UTF-8');
                                                echo $title . '…';
                                            } else {
                                                echo $post->post_title;
                                            }
                                            ?>
                                        </a></li>
                            <?php endwhile;
                            endif;
                            wp_reset_query(); ?>
                        </ul>
                        <a class="topnews_link link01" href="news/">more</a>
                    </section>

                    <section class="content_sec size50 topabout bg04 bgcolor01"><a class="topabout_main link01" href="about/oyama.php">
                            <p class="content_name">ABOUT</p>
                            <h2 class="content_ttl"><span class="font_en">OYAMA FACTORY</span>小山工場</h2>

                        </a></section>
                    <section class="content_sec size50 topabout bg05 bgcolor01"><a class="topabout_main link01" href="about/iot.php">
                            <p class="content_name">ABOUT</p>
                            <h2 class="content_ttl"><span class="font_en">SMART FACTORY<br>/SMART
                                    WORK</span></h2>
                        </a>
                    </section>
                    <section class="content_sec size33 topabout bg01"><a class="topabout_main link01" href="about/address.php">
                            <p class="content_name">ABOUT</p>
                            <h2 class="content_ttl"><span class="font_en">ADDRESS</span>国内/海外拠点</h2>
                            <p class="topabout_mes"><span>DOMESTIC BASES</span>小松/小山<span>OVERSEAS
                                    BASES</span>大連/青島/徐州/無錫</p>
                        </a></section>
                    <section class="content_sec size33 topabout bg02 bgcolor01"><a class="topabout_main link01" href="about/history.php">
                            <p class="content_name">ABOUT</p>
                            <h2 class="content_ttl"><span class="font_en">HISTORY</span>沿革</h2>
                            <p class="topabout_mes">DENGYOは創業77年の歴史を持つ会社です。</p>
                        </a></section>
                    <section class="content_sec size33 topabout bg03 bgcolor01"><a class="topabout_main link01" href="about/company.php">
                            <p class="content_name">ABOUT</p>
                            <h2 class="content_ttl"><span class="font_en">COMPANY</span>会社概要</h2>
                        </a></section>

                    <section class="content_sec size100 topinstagram">
                        <h2 class="topinstagram_ttl font_en">INSTAGRAM</h2>

                        <!--
                        <ul class="topinstagram_list">
                            <li><a href="https://www.instagram.com/p/B7UXzMxJbi9/?utm_source=ig_web_copy_link" target="_blank" style="background-image: url(img/home/insta_img01.jpg);"><img src="img/home/topinstagram_bg.png" alt=""></a></li>
                            <li><a href="https://www.instagram.com/p/B6SGvazJjux/?utm_source=ig_web_copy_link" target="_blank" style="background-image: url(img/home/insta_img02.jpg);"><img src="img/home/topinstagram_bg.png" alt=""></a></li>
                            <li><a href="https://www.instagram.com/p/B5t3qcOJhfl/?utm_source=ig_web_copy_link" target="_blank" style="background-image: url(img/home/insta_img03.jpg);"><img src="img/home/topinstagram_bg.png" alt=""></a></li>
                            <li><a href="https://www.instagram.com/p/B5PC5-LpHpT/?utm_source=ig_web_copy_link" target="_blank" style="background-image: url(img/home/insta_img04.jpg);"><img src="img/home/topinstagram_bg.png" alt=""></a></li>
                        </ul>
-->
                        <ul id="instafeed" class="topinstagram_list"></ul>
                        <script>
                            $(function() {
                                $.ajax({
                                    type: 'GET',
                                    url: 'https://graph.facebook.com/v3.0/17841406570744888?fields=name%2Cmedia.limit(4)%7Bcaption%2Clike_count%2Cmedia_url%2Cpermalink%2Ctimestamp%2Cusername%7D&access_token=EAAdGD5yPeC0BAMhWqJ0QI8v96LSxy4DmJvpXuCTvnkSuXoTyKC1ZBAZA8OT4XZAWiHdubu0ZCL7yvBKRyGofxSCZCZBgjLWGPhrQ6KjHFCKxFRzpZAZBZBtJlSLkvu5wCOerNsBdsn9N2vksJZCKsdyxvBluE0pOXCIOhqe4XO7Qv4H5l2SoKtAPmS',
                                    dataType: 'json',
                                    success: function(json) {

                                        var html = '';
                                        var insta = json.media.data;
                                        for (var i = 0; i < insta.length; i++) {
                                            html += '<li ><a href="' + insta[i].permalink + '" target="_blank"><img src="' + insta[i].media_url + '"></a></li>';
                                        }
                                        $("#instafeed").append(html);
                                    },
                                    error: function() {

                                        //エラー時の処理
                                    }
                                });
                            });
                        </script>

                        <a class="topinstagram_link link01" href="https://instagram.com/dengyo1948?igshid=1xxkcwwh40ppp" target="_blank">more</a>
                    </section>
                </div>
            </div>


        </main>
        <?php echo $HTML['pageFooter']; ?>
    </div>
    <?php echo $HTML['pageFooterJs']; ?>
    <script src="js/home.js"></script>
</body>

</html>