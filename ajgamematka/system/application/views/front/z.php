<?php
/* Database config (supports Render/Aiven env vars + local XAMPP fallback) */
$servername = getenv('DB_HOST') ?: "localhost";
$db_port    = (int)(getenv('DB_PORT') ?: 3306);
$username   = getenv('DB_USER') ?: "root";
$password   = getenv('DB_PASS') !== false ? getenv('DB_PASS') : "";
$db         = getenv('DB_NAME') ?: "u428789313_ajgames";

date_default_timezone_set("Asia/Calcutta");

$conn = mysqli_init();
if (getenv('DB_SSL') === 'true') {
    mysqli_options($conn, MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, false);
    mysqli_ssl_set($conn, NULL, NULL, NULL, '/etc/ssl/certs', NULL);
    mysqli_real_connect($conn, $servername, $username, $password, $db, $db_port, NULL, MYSQLI_CLIENT_SSL | MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT);
} else {
    mysqli_real_connect($conn, $servername, $username, $password, $db, $db_port);
}


$cur_date = date("Y-m-d");
$cur_date_1 = date("d-m-Y");
$day = date("l");
// $cur_date = "2022-12-09";

$sql = "SELECT tb_weekday_games.*,tb_games.* FROM `tb_weekday_games` LEFT JOIN `tb_games` On tb_weekday_games.game_id = tb_games.game_id   WHERE tb_games.status = '1'AND tb_weekday_games.name='" . $day . "'";


// $sql = "SELECT tb_game_result_history.*,tb_games.* FROM `tb_game_result_history` LEFT JOIN `tb_games` On tb_game_result_history.game_id = tb_games.game_id LEFT JOIN promotions WHERE tb_games.status = '1' AND tb_game_result_history.result_date = '" . $cur_date . "' ";

//$sql="SELECT tb_game_result_history.*,tb_bid_history.*,tb_weekday_games.* FROM `tb_bid_history` LEFT JOIN `tb_game_result_history` On tb_game_result_history.game_id = tb_bid_history.game_id LEFT JOIN `tb_weekday_games` On tb_weekday_games.game_id = tb_bid_history.game_id WHERE tb_bid_history.status = '1' AND tb_bid_history.bid_date = '" . $cur_date . "' AND tb_weekday_games.name='" . $day . "'";

//$sql = "SELECT tb_game_result_history.*,tb_bid_history.*,tb_weekday_games.* FROM `tb_bid_history` LEFT JOIN `tb_game_result_history` On tb_game_result_history.game_id = tb_bid_history.game_id LEFT JOIN `tb_weekday_games` On tb_weekday_games.game_id = tb_bid_history.game_id WHERE tb_bid_history.status = '1' AND tb_bid_history.bid_date = '" . $cur_date . "' AND tb_game_result_history.result_date='" . $cur_date . "' AND tb_weekday_games.name='" . $day . "'";
//(SELECT tb_bid_history.*,tb_weekday_games.* FROM `tb_bid_history` LEFT JOIN `tb_weekday_games` On tb_weekday_games.game_id = tb_bid_history.game_id  WHERE tb_bid_history.status = '1' AND tb_bid_history.bid_date = '2022-12-13' AND tb_weekday_games.name='Tuesday');
//$sql = "SELECT tb_game_result_history.*,tb_bid_history.*,tb_weekday_games.* FROM `tb_bid_history` LEFT JOIN `tb_game_result_history` On tb_game_result_history.game_id = tb_bid_history.game_id LEFT JOIN `tb_weekday_games` On tb_weekday_games.game_id = tb_bid_history.game_id WHERE tb_bid_history.status = '1' AND tb_bid_history.bid_date = '" . $cur_date . "'  AND tb_weekday_games.name='" . $day . "'";

//$sql= "SELECT tb_game_result_history.*,tb_bid_history.*,tb_games.* FROM `tb_game_result_history` LEFT JOIN `tb_bid_history` On tb_game_result_history.game_id = tb_bid_history.game_id LEFT JOIN `tb_games` On tb_games.game_id = tb_bid_history.game_id WHERE tb_bid_history.status = '1' AND tb_bid_history.bid_date = '" . $cur_date . "' AND tb_game_result_history.result_date='".$cur_date."'";


//$sql="SELECT tb_bid_history.*,tb_weekday_games.* FROM `tb_bid_history` LEFT JOIN `tb_weekday_games` On tb_weekday_games.game_id = tb_bid_history.game_id WHERE tb_bid_history.status = '1' AND tb_bid_history.bid_date = '" . $cur_date . "'  AND tb_weekday_games.name='" . $day . "'";
// echo "<pre>";
// print_r($sql);
// die();
	
$sff = mysqli_query($conn, $sql);
// echo "<pre>";
// print_r($sff);
// die();
?>

<html lang="en">

<head>
      <meta http-equiv="content-type" content="text/html;charset=UTF-8">
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1">
    
	<title>Krishna | Online Matka Play &amp; Live Results</title>
	<meta name="description" content="Play Online Matka safely and easily with Krishna. Get fast live results, daily market charts, game rates, and instant updates on the Krishna app.">
	<meta name="keywords" content="Krishna, Krishna Online Matka, Krishna App, Krishna Live Result, Krishna Matka Chart, Online Matka Play, Krishna Download" />
    <meta charset="UTF-8">
    <meta property="og:title" content="Krishna | Online Matka Play &amp; Live Results">
    <meta property="og:type" content="website">
    <meta property="og:image" content="<?php echo base_url(); ?>assets/img/logo-2.png">
    <meta property="og:site_name" content="Krishna">
    <meta property="og:description" content="Play Online Matka safely and easily with Krishna. Get fast live results, daily market charts, and instant updates on the Krishna app." />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="<?php echo base_url(); ?>assets/img/fv.png" type="image/x-icon">
    <link rel="icon" href="<?php echo base_url(); ?>assets/img/fv.png" type="image/x-icon">
    <!-- CSS only -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.1.0/css/all.css" rel="stylesheet">
     <link type="text/css" rel="stylesheet" href="<?php echo base_url(); ?>assets/css/bootstrap.min.css">
    <link type="text/css" rel="stylesheet" href="<?php echo base_url(); ?>assets/css/animate.css">
    <link type="text/css" rel="stylesheet" href="<?php echo base_url(); ?>assets/css/newfont.css">
    <link type="text/css" rel="stylesheet" href="<?php echo base_url(); ?>assets/css/owl.carousel.css">
    <link type="text/css" rel="stylesheet" href="<?php echo base_url(); ?>assets/css/fontawesome-all.css">
    <link type="text/css" rel="stylesheet" href="<?php echo base_url(); ?>assets/css/swiper.css">
    <link type="text/css" rel="stylesheet" href="<?php echo base_url(); ?>assets/css/jquery.bxslider.css">
    <link type="text/css" rel="stylesheet" href="<?php echo base_url(); ?>assets/css/jquery.mCustomScrollbar.min.css">
    <link type="text/css" rel="stylesheet" href="<?php echo base_url(); ?>assets/css/odometer-theme-default.css">
    <link type="text/css" rel="stylesheet" href="<?php echo base_url(); ?>assets/css/flaticon.css">
    <link type="text/css" rel="stylesheet" href="<?php echo base_url(); ?>assets/css/style.css">
    
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-5JP4HQ4');</script>
<!-- End Google Tag Manager -->

<!--Real front-->    
    <!--<script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "WebSite",
  "name": "Krishna Online",
  "url": "https://Krishnastaronline/App/",
  "potentialAction": {
    "@type": "SearchAction",
    "target": "{search_term_string}",
    "query-input": "required name=search_term_string"
  }
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "Krishna Online",
  "url": "https://Krishnastaronline/App/",
  "logo": "https://Krishnastaronline/App/asset/assets/img/logo-2.png",
  "sameAs": [
    "https://www.facebook.com/groups/2364703423626623/?ref=share",
    "https://www.youtube.com/channel/UC9UqQLvobvt3_ZiYmu2FYAA/featured"
  ]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [{
    "@type": "Question",
    "name": "What is Krishna Online?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Krishna Online Game is a game of perfect guess and a game of applying your Luck. People play the Krishna Online Game with utmost passion and an oversized scale. This game is quite fashionable as it is a game of mind it will hold you until the end."
    }
  },{
    "@type": "Question",
    "name": "What is the History of Krishna Online?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "For the first time, the game was played around 1961 in the Worli region of India. During the 1980s And 1990s this game become so popular. This is considered as one of the most exciting and very loving games in which you can win cash prize just by playing the game. So this makes the Krishna Online Game growing so fast in India."
    }
  },{
    "@type": "Question",
    "name": "Why Krishna Online is popular in India?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "In India, Krishna Online Game is that enables you to win an outsized chunk of cash. In this game, you can win money through speculations. Yes, this game has now become popular as one of the most lotteries winning game in the country."
    }
  },{
    "@type": "Question",
    "name": "What are the types of Krishna Online?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Here are a few well known or most popular Krishna Online Games;
Matka: A game in which a Matka is used to draw numbers, the word Matka is a Hindi word which English meaning is earthen pot. As to play this game we use this so we called it a Matka game.
Single: This kind of Krishna Online Game is based on number Guessing. Yes, you have to choose a number in between 0 to 9 and betting over that number.
Jodi/Pair: This is also a number guessing game like Single. But in this case, you have to bet over any pair of digits from 00 to 99.
Patti/Panna: There is another variant in the list called Patti and Panna. This is the result of some three digits which come as a result of betting and thus the smartest thing is that every three-digit number is Patti/Panna but you only use a limited three-digit number together. And this increases the range of the game.
Open Result / Close Result: And it is full of enthusiasm. You may not know but you find two parts in the results of this Krishna Online Game."
    }
  },{
    "@type": "Question",
    "name": "How can I play satta online?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Thanks to digital transformation, playing Krishna Online has become easier than ever. With our Krishna Online app, we bring you an entertaining and engaging world of online Krishna Online guessing games. With a simple Krishna Online download, you can enjoy the game anywhere anytime, and become the Krishna. Moreover, downloading this app will not cost you anything."
    }
  },{
    "@type": "Question",
    "name": "How can I bet Matka?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "The Matka guessing game is based on a random selection of numbers and placing your bets. Players have to choose a number between 0 to 9 and lastly, the chit is drawn digitally to reveal the winners. In the Krishna app, all the games are mentioned in the dashboard, so you can directly choose the game and start Matka guessing without hassle. You will be shown the Krishna results after the game time is up."
    }
  },{
    "@type": "Question",
    "name": "How is Satta king number calculated?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Winning in Satta Krishna is all about how well you are at guessing the numbers. There will be two draws and in the first draw, you have to pick three numbers from 0 to 9. The final number that comes out is the addition of all the three numbers that you have chosen. For instance, if you have selected 2, 5, and 6 and the final number would be 13. And, if you want to use only one digit of the final number then it would be 4 and your first draw will look something like this- 2, 5, and 6 x 3.
Coming to the second pick of number, is drawn the same way as the first day. You can choose any random number for example 2, 4, and 8. Adding them together will you a sum of 13. Out of the final number, you will use the last digit, hence your final pick will look be 2, 4, and, 8 x3.
In the end, your card will appear like= (2, 5, and 6 x 3) X (2, 4, and, 8 x3)"
    }
  },{
    "@type": "Question",
    "name": "How many types of Matka gambling games are there?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "There are two types of Matka gambling games which include Krishna and Worli Matka. While the Krishna runs throughout the week, Worli Matka runs only 5 days a week (Monday to Friday)."
    }
  },{
    "@type": "Question",
    "name": "Who is the real Matka King?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Ratan Khatri is known as the Matka King and he controlled the nationwide illegal gambling networks between 1960 to 1990. He had many international connections and hundreds of punters and dealers spawned across the globe."
    }
  }]
}
</script>-->

    
    <style>
        :root {
            --krishna-navy-dark: #081829;
            --krishna-navy: #0F2942;
            --krishna-teal: #0D9488;
            --krishna-gold: #F5C542;
            --krishna-gold-deep: #D4AF37;
            --krishna-bg: #F0F5FA;
            --krishna-text: #0F172A;
        }
        body.dia-home { background-color: var(--krishna-bg) !important; color: var(--krishna-text); }
        .dia-logo img { height: 58px !important; width: auto !important; max-width: none !important; max-height: 58px !important; object-fit: contain; display: block; }
        .dia-main-header.dia-sticky-menu .dia-logo img { height: 48px !important; width: auto !important; max-width: none !important; max-height: 48px !important; object-fit: contain; display: block; }
        .m-brand-logo img { height: 64px !important; width: auto !important; max-width: none !important; }
        .dia-footer-logo img { height: 96px !important; width: auto !important; max-width: none !important; }
        /* Hide old yellow/orange static decorative PNG shapes */
        .banner-img1, .banner-shape1, .banner-side-shape1, .banner-side-shape2,
        .dia-service-shape, .how-work-bg-shape, .hw-shape1, .hw-shape2,
        .ei-appdownloaad-shape, .tst-side-shape, .test-shape1, .test-shape2,
        .ei-faq-shape, .newslatter-shape { display: none !important; }
        .navbar-nav .nav-link, .dia-main-navigation li a { color: #E2E8F0 !important; font-weight: 600; }
        .navbar-nav .nav-link.active, .navbar-nav .nav-link:hover, .dia-main-navigation li a:hover { color: var(--krishna-gold) !important; }
        .dia-main-header .dia-main-navigation li a:before { background-image: linear-gradient(90deg, var(--krishna-gold-deep), var(--krishna-gold)) !important; height: 3px !important; }
        .dia-main-header { background: transparent !important; top: 0; left: 0; right: 0; z-index: 999; }
        .dia-main-header.dia-sticky-menu,
        .dia-main-header.sticky-menu {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            z-index: 9999 !important;
            background-color: rgba(8, 24, 41, 0.97) !important;
            padding: 10px 0 !important;
            box-shadow: 0 4px 20px rgba(8, 24, 41, 0.35) !important;
            border-bottom: 2px solid var(--krishna-gold-deep);
        }
        .dia-main-header.dia-sticky-menu .dia-main-header-content { display: flex; align-items: center; justify-content: space-between; }
        .dia-main-header.dia-sticky-menu .dia-logo { margin-top: 0 !important; float: none !important; }
        .dia-main-header.dia-sticky-menu .dia-main-menu-item { float: none !important; }
        .dia-main-header.dia-sticky-menu .dia-main-navigation { padding: 8px 0 !important; }
        #dia-banner, .bg-black { background: linear-gradient(135deg, #081829 0%, #0F2942 55%, #115E59 100%) !important; border-bottom: 4px solid var(--krishna-gold-deep); }
        #dia-banner::before, #dia-banner::after { display: none !important; }
        .dia-service-section, section.py-5, #dia-testimonial, #dia-newslatter, #ei-appdownload { background: #F0F5FA !important; background-image: none !important; }
        .dia-service-section { background: #ffffff !important; }
        .dia-banner-tag { color: var(--krishna-gold) !important; font-weight: 600; letter-spacing: 0.5px; }
        .dia-banner-content h1, .dia-banner-content h1 b { color: #ffffff !important; }
        .dia-banner-content .cd-words-wrapper b { color: var(--krishna-gold) !important; }
        .dia-service-section { background-color: #ffffff; }
        .dia-section-title h2, .eight-section-title h2 { color: var(--krishna-navy) !important; }
        .eight-section-title h2 span, .dia-section-title h2 b { color: var(--krishna-teal) !important; }
        .eight-section-title .eg-title-tag { color: var(--krishna-navy) !important; }
        .dia-banner-section .dia-banner-content .dia-banner-btn .dia-abt-btn {
            width: auto !important;
            height: auto !important;
            line-height: normal !important;
            background: transparent !important;
            overflow: visible !important;
            border-radius: 50px !important;
        }
        .dia-banner-section .dia-banner-content .dia-banner-btn .dia-abt-btn:before {
            display: none !important;
        }
        .dia-banner-btn .dia-abt-btn a.krishna-hero-apk-btn,
        .krishna-hero-apk-btn {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 14px !important;
            margin: 0 !important;
            padding: 14px 32px !important;
            border-radius: 50px !important;
            background: linear-gradient(135deg, #D4AF37 0%, #F5C542 100%) !important;
            color: #081829 !important;
            border: 2px solid #FDE68A !important;
            box-shadow: 0 12px 30px rgba(245, 197, 66, 0.35) !important;
            text-decoration: none !important;
            transition: all 0.25s ease !important;
        }
        .krishna-hero-apk-btn:hover {
            background: #ffffff !important;
            color: #081829 !important;
            border-color: var(--krishna-gold) !important;
            transform: translateY(-2px);
            box-shadow: 0 14px 34px rgba(255, 255, 255, 0.25) !important;
        }
        .dia-banner-btn .dia-abt-btn .krishna-hero-apk-btn i,
        .krishna-hero-apk-btn i {
            position: static !important;
            left: auto !important;
            top: auto !important;
            margin: 0 !important;
            flex-shrink: 0 !important;
            font-size: 30px !important;
            color: #081829 !important;
            line-height: 1 !important;
        }
        .krishna-hero-apk-btn .apk-btn-text {
            display: flex;
            flex-direction: column;
            text-align: left;
            line-height: 1.15;
        }
        .krishna-hero-apk-btn .apk-btn-text small {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            opacity: 0.85;
            color: #081829 !important;
        }
        .krishna-hero-apk-btn .apk-btn-text strong {
            font-size: 18px;
            font-weight: 800;
            color: #081829 !important;
        }
        .dia-service-section .dia-service-btn .dia-service-more {
            width: auto !important;
            height: auto !important;
            line-height: normal !important;
            background: transparent !important;
            border-radius: 50px !important;
            overflow: visible !important;
        }
        .dia-service-section .dia-service-btn .dia-service-more:before {
            display: none !important;
        }
        .dia-service-section .dia-service-btn .dia-service-more a {
            display: inline-block !important;
            width: auto !important;
            padding: 14px 32px !important;
            line-height: 1.3 !important;
            white-space: nowrap;
            border-radius: 50px !important;
            font-size: 15px !important;
            font-weight: 700 !important;
            background: linear-gradient(135deg, #0F2942 0%, #0D9488 100%) !important;
            color: #ffffff !important;
            border: 2px solid var(--krishna-gold-deep) !important;
            box-shadow: 0 8px 20px rgba(15, 41, 66, 0.25) !important;
            transition: all 0.25s ease !important;
        }
        .dia-service-section .dia-service-btn .dia-service-more a:hover {
            background: linear-gradient(135deg, #D4AF37 0%, #F5C542 100%) !important;
            color: #081829 !important;
            transform: translateY(-2px);
        }
        .service_read_more {
            margin-top: 32px !important;
            padding-bottom: 12px !important;
        }
        .service_read_more a {
            display: inline-block !important;
            padding: 15px 40px !important;
            border-radius: 50px !important;
            font-size: 16px !important;
            font-weight: 700 !important;
            letter-spacing: 0.4px;
            text-decoration: none !important;
            background: linear-gradient(135deg, #D4AF37 0%, #F5C542 100%) !important;
            color: #081829 !important;
            border: 2px solid #FDE68A !important;
            box-shadow: 0 10px 26px rgba(245, 197, 66, 0.35) !important;
            transition: all 0.25s ease !important;
        }
        .service_read_more a:hover {
            background: #ffffff !important;
            color: #081829 !important;
            border-color: var(--krishna-gold) !important;
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(255, 255, 255, 0.25) !important;
        }
        .eg-how-work-section { background-color: var(--krishna-bg); }
        .eg-how-work-icon-text .scroller-no {
            background: linear-gradient(135deg, #0F2942 0%, #0D9488 100%) !important;
            color: var(--krishna-gold) !important;
        }
        .pr-mark-feature-inner-icon {
            background: linear-gradient(135deg, #0F2942 0%, #0D9488 100%) !important;
            color: var(--krishna-gold) !important;
            box-shadow: 0 8px 20px rgba(13, 148, 136, 0.25) !important;
        }
        .pr-mark-feature-inner-text h3 a { color: var(--krishna-navy) !important; }
        .newbg { background: linear-gradient(135deg, #081829 0%, #0F2942 50%, #115E59 100%) !important; }
        #dia-about .title_tag {
            display: inline-block !important;
            background: rgba(245, 197, 66, 0.14) !important;
            border: 1px solid rgba(245, 197, 66, 0.55) !important;
            color: var(--krishna-gold) !important;
            padding: 7px 20px !important;
            border-radius: 999px !important;
            font-size: 14px !important;
            font-weight: 700 !important;
            letter-spacing: 0.6px;
            margin-bottom: 14px !important;
        }
        #dia-about .saas_two_section_title h2 {
            color: #ffffff !important;
            font-size: 38px !important;
            font-weight: 800 !important;
            line-height: 1.25 !important;
            letter-spacing: 0.4px;
        }
        #dia-about .saas_two_section_title h2 span {
            color: var(--krishna-gold) !important;
            font-weight: 700 !important;
            font-size: 30px !important;
            letter-spacing: 1.2px;
        }
        .service_content_box {
            background: #ffffff !important;
            border-radius: 14px !important;
            border-top: 4px solid var(--krishna-gold-deep);
            box-shadow: 0 10px 25px rgba(8, 24, 41, 0.2) !important;
        }
        .service_text_box h3 { color: var(--krishna-navy) !important; font-weight: 700; }
        .result-label { font-size: 16px; font-weight: 700; color: var(--krishna-teal); margin-bottom: 6px; }
        .price-box {
            color: var(--krishna-navy) !important;
            background-color: #F0F5FA !important;
            border: 1px solid #CBD5E1;
            border-radius: 8px !important;
            font-weight: 700;
        }
        .time-table table th {
            background-color: var(--krishna-navy) !important;
            color: var(--krishna-gold) !important;
            border-color: var(--krishna-navy) !important;
        }
        .table-striped tbody tr:nth-of-type(odd) { background-color: #F0F5FA !important; color: var(--krishna-text) !important; }
        .table-striped tbody tr:nth-of-type(even) { background-color: #ffffff !important; color: var(--krishna-text) !important; }
        .time-table a { color: var(--krishna-teal) !important; font-weight: 700; }
        .table td { font-weight: 600; color: var(--krishna-text); }
        .ei-faq-section { background-color: var(--krishna-bg); }
        .ei-faq .ei-faq-header button { color: var(--krishna-navy) !important; font-weight: 600; }
        .ei-faq.faq_bg { border-left: 4px solid var(--krishna-teal); }
        #dia-footer { background: linear-gradient(180deg, #081829 0%, #040D17 100%) !important; border-top: 3px solid var(--krishna-gold-deep); }
        .dia-footer-social i { font-size: 22px; color: var(--krishna-gold); }
        .dia-footer-shape3 { z-index: 1; }

        html, body.dia-home { overflow-x: hidden !important; max-width: 100% !important; }
        .dia-service-btn { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; }
        .dia-service-btn .dia-service-more,
        .dia-service-btn .dia-service-review { float: none !important; }

        @media screen and (max-width: 991px) {
            .dia-main-header .dia-logo img { height: 48px !important; max-height: 48px !important; }
            .dia-main-header.dia-sticky-menu { padding: 8px 0 !important; }
            .dia-main-header.dia-sticky-menu .dia-logo img { height: 42px !important; max-height: 42px !important; }
            .dia-mobile_menu_button { top: 14px !important; right: 16px !important; }
            .dia-mobile_menu_content { background: #081829 !important; }
            .dia-mobile_menu_content .dia-mobile-main-navigation li a { color: #E2E8F0 !important; border-color: rgba(255,255,255,0.12) !important; }
            .dia-mobile_menu_content .dia-mobile-main-navigation li a:hover { color: var(--krishna-gold) !important; }
            #dia-banner .banner-img2 { opacity: 0.22 !important; pointer-events: none; }
            .dia-banner-section .dia-banner-content { padding-top: 120px !important; padding-bottom: 60px !important; }
        }

        @media screen and (max-width: 767px) {
            .dia-banner-content h1 { font-size: 30px !important; line-height: 1.25 !important; }
            .dia-banner-content .cd-words-wrapper b { font-size: 26px !important; }
            .krishna-hero-apk-btn { padding: 12px 24px !important; gap: 12px !important; }
            .krishna-hero-apk-btn i { font-size: 26px !important; }
            .krishna-hero-apk-btn .apk-btn-text strong { font-size: 16px !important; }
            .dia-service-btn { flex-direction: column; align-items: flex-start; gap: 14px; }
            #dia-about .saas_two_section_title h2 { font-size: 28px !important; }
            #dia-about .saas_two_section_title h2 span { font-size: 22px !important; }
            .service_content_box { padding: 18px 14px !important; }
            .service_text_box h3 { font-size: 20px !important; margin: 12px 0 !important; }
            .service_text_box .d-flex { gap: 8px; justify-content: space-between; }
            .service_text_box .d-flex > div { flex: 1 1 0; margin-left: 0 !important; text-align: center; }
            .result-label { font-size: 13px !important; white-space: nowrap; }
            .price-box { font-size: 18px !important; padding: 10px 6px !important; }
            .service_read_more a { padding: 13px 28px !important; font-size: 15px !important; }
            .time-table table th, .time-table table td { padding: 10px 8px !important; font-size: 13px !important; white-space: nowrap; }
            .ei-faq .ei-faq-header button { font-size: 15px !important; padding-right: 36px !important; }
            .dia-footer-logo { text-align: center; }
            .dia-footer-logo img { margin: 0 auto; }
            .dia-copyright-text { text-align: center; }
        }

        @media screen and (max-width: 600px) {
            .ei-faq-section .fq-shape-style1,
            .ei-faq-section .fq-shape-style2,
            .ei-faq-section .fq-shape-style3,
            .ei-faq-section .fq-shape-style4,
            .ei-faq-section .fq-shape-style5,
            .ei-faq-section .fq-shape-style6 { display:none; }
        }
    </style>
   </head>
<!--<body data-spy="scroll" data-target="#navbarCodeply" data-offset="70" style="overflow: visible;">-->

<body class="dia-home" data-spy="scroll" data-target=".dia-main-navigation" data-offset="80">
		


    <!-- preloader - start -->
   <!-- <div class="up">
        <a href="#" id="scrollup" class="dia-scrollup text-center"><i class="fas fa-angle-up"></i></a>
        
        <a tooltip="Whatsapp" href="https://wa.me/9928200665?text=Hello" style="display: inline;
    background-color: #00ff0a;bottom:80px;" class="dia-scrollup text-center" target="_blank">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 40 448 512"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/></svg>
        </a>
    </div>-->
    <!-- Start of header section
        ============================================= -->
        <header id="dia-header" class="dia-main-header">
            <div class="container">
                <div class="dia-main-header-content clearfix">
                    <div class="dia-logo float-left">
                        <a href="#"><img class="lazyload" src="<?php echo base_url(); ?>assets/img/logo-2.png?v=2" alt="Krishna Online"></a>
                    </div>
                    <div class="dia-main-menu-item float-right">
                        <nav class="rounded dia-main-navigation  clearfix ul-li">
                            <ul id="main-nav" class="navbar-nav text-capitalize clearfix">
                                <li><a class="nav-link" href="#dia-banner">Home</a></li>
                                <li><a class="nav-link" href="#dia-service">About Us</a></li>
                                <li><a class="nav-link" href="#dia-about">Live Chart</a></li>
                                <li><a class="nav-link" href="#dia-portfolio">How to Play</a></li>
                                
					            <!--<li><a class="nav-link" href="/blog">blog</a></li>-->
                                
                            </ul>
                        </nav>
                    </div>
                </div>
                <!-- /desktop menu -->
                <div class="dia-mobile_menu relative-position">
                    <div class="dia-mobile_menu_button dia-open_mobile_menu">
                        <i class=""><img src="<?php echo base_url(); ?>assets/img/bars-icon-image.png"></i>
                    </div>
                    <div class="dia-mobile_menu_wrap">
                        <div class="mobile_menu_overlay dia-open_mobile_menu"></div>
                        <div class="dia-mobile_menu_content">
                            <div class="dia-mobile_menu_close dia-open_mobile_menu">
                                <i class=""><img src="<?php echo base_url(); ?>assets/img/cancel-btn-icon.png"></i>
                            </div>
                            <div class="m-brand-logo text-center">
                                <a href="#"><img class="lazyload" src="<?php echo base_url(); ?>assets/img/logo2.png?v=2" alt="Krishna Online"></a>
                            </div>
                            <nav class="dia-mobile-main-navigation  clearfix ul-li">
                               <ul id="m-main-nav" class="navbar-nav text-capitalize clearfix">
                                <li> <a href="#">Home</a></li>
                                <li><a href="#dia-service">About Us</a></li>
                                <li><a href="#dia-about">Live Chart</a></li>
                                <li><a href="#dia-portfolio">How to Play</a></li>
                            </ul>
                        </nav>
                    </div>
                </div>
                <!-- /mobile-menu -->
            </div>
        </div>
    </header>
    <!-- End of header section
        ============================================= -->

    <!-- Start of Banner section
        ============================================= -->    
        <section id="dia-banner" class="bg-black dia-banner-section position-relative">
            <div class="banner-side-img banner-img1 position-absolute"><img class="lazyload" src="<?php echo base_url(); ?>assets/img/ns2.png" alt="Krishna"></div>
            <div class="banner-side-img banner-img2 position-absolute"><img class="lazyload" src="<?php echo base_url(); ?>assets/img/ns12.png" alt="Krishna"></div>
            <div class="container">
                <div class="dia-banner-content dia-headline pera-content">
                    <span class="dia-banner-tag">Welcome to Krishna Online Matka!</span>
                    <h1 class="cd-headline clip is-full-width">Download Official Krishna Online Matka App!
					<br>
                        <span class="cd-words-wrapper">
                            <b class="is-visible">Fast Live Results!</b>
                            <b>Play Anytime, Anywhere</b>
                            <b>Trusted Online Matka</b>
                        </span>
                    </h1>
                   
                    <div class="dia-banner-btn d-flex">
						<div class="dia-abt-btn right-btn d-inline-block">
                            <a class="krishna-hero-apk-btn" href="<?php echo base_url('app/krishna.apk'); ?>?v=6" download="Krishna.apk">
                                <i class="fab fa-android" aria-hidden="true"></i>
                                <span class="apk-btn-text">
                                    <small>Free Android App</small>
                                    <strong>Download APK</strong>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="banner-shape1 position-absolute"><img class="lazyload" src="<?php echo base_url(); ?>assets/img/pls2.png" alt=""></div>
            <div class="banner-side-shape2 position-absolute" data-parallax='{"y" : -30}'><img class="lazyload" src="<?php echo base_url(); ?>assets/img/bsi2.png" alt="Krishna Online Website design"></div>
            <div class="banner-side-shape1 position-absolute" data-parallax='{"y" : 30}'><img class="lazyload" src="<?php echo base_url(); ?>assets/img/bsi1.png" alt="Krishna Online Website design"></div>
        </section>
    <!-- End of Banner section
        ============================================= -->

    <!-- Start of Service section
        ============================================= --> 
<section id="dia-service" class="pt-5 dia-service-section">
            <div class="container">
                <div class="dia-service-content">
                    <div class="row">
                        
                        <div class="col-lg-4 col-md-12">
                            <div class="dia-service-img position-relative">
                                <img class="lazyload" src="<?php echo base_url(); ?>assets/img/s22.png" alt="Indian Krishna Krishna Online King">
                                <div class="dia-service-shape dia-service-shape1 position-absolute"><img class="lazyload" src="<?php echo base_url(); ?>assets/img/s2.png" alt=""></div>
                                <div class=" dia-service-shape dia-service-shape2 position-absolute"><img class="lazyload" src="<?php echo base_url(); ?>assets/img/s3.png" alt=""></div>
                            </div>
                        </div>
                        <div class="col-lg-8 col-md-12">
                            <div class="dia-service-text">
                                <div class="dia-section-title text-left text-capitalize dia-headline">
                                    <h2 class="text-black"><b>About Krishna Online Matka</b></h2>
                                </div>
                                <div class="dia-service-details clearfix">
                                    <div class="dia-service-item dia-headline ul-li-block wow fadeFromUp" data-wow-delay="0ms" data-wow-duration="1500ms">
                                        <p class="fw-bold text-black">Krishna is your trusted destination for Online Matka Play, real-time market results, and accurate daily charts. Enjoy a smooth, fast, and user-friendly experience across Main Market, Starline, and Gali Disawar games directly from the official Krishna Android app.</p>
										<p class="fw-bold text-black">With Krishna, you get transparent game rates, instant result updates, secure wallet management, and dedicated customer support. Whether you are checking daily charts for Kalyan, Milan Day, Rajdhani Day, or Madhur Day, everything is available in one convenient place.</p>
                                       
                                    </div>
                                   
                                </div>
                                
                                <div class="dia-service-btn">
                                    <div class="dia-service-more text-center float-left">
                                        <a href="<?php echo base_url('app/krishna.apk'); ?>?v=6" download="Krishna.apk">Download Krishna App</a>
                                    </div>
                                    <div class="dia-service-review float-right">
                                        <div class="dia-service-rate ul-li">
                                            <img src="<?php echo base_url(); ?>assets/img/star-icons2.png" alt="5-star rating">
                                            <div class="dia-service-rate-text">
                                                Trusted by <span>10,000+ players</span>
                                                with <span>99%</span> 5-star ratings
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                
                
                
<!--JP-->                
<div class="row">
    <div class="col-lg-12 col-md-12">
        <div class="dia-section-title text-left text-capitalize dia-headline">
            <br><br>
            <h2 class="text-black">Experience Seamless Play with the<br><b>Krishna Online Matka</b> Mobile App</h2>
        </div>
        <div class="dia-service-details clearfix">
            <div class="dia-service-item dia-headline ul-li-block wow fadeFromUp" data-wow-delay="0ms" data-wow-duration="1500ms">
                <p class="fw-bold text-black">
                    Krishna brings the excitement of traditional Matka number games into a modern, intuitive, and reliable mobile platform. No more waiting for updates or searching across multiple sites — get instant open/close results, live charts, and easy bidding right on your smartphone.
                    <br><br>
                    The official Krishna Android app is lightweight, fast, and free to download via APK. Sign up in under two minutes with your mobile number, set your security PIN, and explore all active daily markets with ease.
                </p>
            </div>
        </div>

    </div>
</div>

<!--JP-->
 </div>
</div>
</section>

<section class="py-5">
<div class="row">
    <div class="container">
        <div class="col-12">
            


<div class="dia-section-title text-left text-capitalize dia-headline">
    <h2>How to Get Started on Krishna</h2>
</div>
<div class="dia-service-details clearfix py-3">
    <div class="dia-service-item dia-headline ul-li-block wow fadeFromUp" data-wow-delay="0ms" data-wow-duration="1500ms">
        <p class="fw-bold text-black">
            At Krishna, our goal is to make your online Matka experience simple, fast, and transparent. Follow these three quick steps to start playing:
            <br><br>
            <b>Step One:</b> Download the official Krishna Android app for free using the Download button on this website.
            <br><br>
            <b>Step Two:</b> Create your Krishna account in under two minutes using your name, mobile number, password, and 4-digit security PIN.
            <br><br>
            <b>Step Three:</b> Open the Krishna dashboard to view live timings, daily charts, and open markets like Kalyan, Milan Day, Madhur Day, Supreme Day, Rajdhani Day, Starline, and Gali Disawar. Place your bids and get instant result notifications.
            <br><br>
            <b>Support &amp; Features:</b> Inside the Krishna app, you can check full Game Rates, Bid History, Winning History, Notices, and How to Play guides anytime. Need help? Reach out to our support team directly via WhatsApp or phone from the app.
        </p>
    </div>
</div>


<div class="dia-section-title text-left text-capitalize dia-headline">
    <h2>Live Charts &amp; Instant Results on Krishna</h2>
</div>
<div class="dia-service-details clearfix py-3">
    <div class="dia-service-item dia-headline ul-li-block wow fadeFromUp" data-wow-delay="0ms" data-wow-duration="1500ms">
        <p class="fw-bold text-black">
            Stay ahead with real-time Krishna result updates and organized market charts. As soon as you log in, you can browse every active market with clear open/close timings and instant result announcements.
            <br><br>
            Choose your preferred game type — Single Digit, Jodi, Single Pana, Double Pana, Triple Pana, Half Sangam, or Full Sangam — and enjoy a smooth, reliable experience on Krishna every day.
        </p>
    </div>
</div>
        </div>
    </div>
</div>
</section>
    <!-- End of Service section
        ============================================= -->  

     <!-- Start of How work  section
        ============================================= -->
        <section id="dia-portfolio" class="eg-how-work-section position-relative">
            <div class="how-work-bg-shape position-absolute"><img class="lazyload" src="<?php echo base_url(); ?>assets/img/hws.png" alt=""></div>
            <div class="container">
                <div class="row">
                    <div class="col-lg-7">
                        <div class="ei-how-work-content-item wow fadeFromUp" data-wow-delay="300ms" data-wow-duration="1500ms">
                            <div class="eight-section-title appeight-headline pera-content text-left">
                                <span class="eg-title-tag">
                                    How Krishna App Works<i class="square-shape"><i></i><i></i><i></i><i></i></i>
                                </span>
                                <h2>Start playing on Krishna in
                                    <span>3 simple steps!</span>
                                </h2>
                            </div>
                            <!-- /title -->
                            <div id="how-workscrollbar" class="how-work-scroller">
                                <div class="eg-how-work-content">
                                    <div class="eg-how-work-icon-text position-relative">
                                        <span class="scroller-no">1</span>
                                        <div class="eg-how-work-text appeight-headline pera-content">
                                            <h3>Download Krishna for Free</h3>
                                            <p class="fw-bold text-black">Tap the Download button above to get the official Krishna Android APK on your phone.</p>
                                        </div>
                                    </div>
                                    <div class="eg-how-work-icon-text position-relative">
                                        <span class="scroller-no">2</span>
                                        <div class="eg-how-work-text appeight-headline pera-content">
                                            <h3>Create Your Profile</h3>
                                            <p class="fw-bold text-black">Sign up with your mobile number, set your password &amp; PIN, and log in securely.</p>
                                        </div>
                                    </div>
                                    <div class="eg-how-work-icon-text position-relative">
                                        <span class="scroller-no">3</span>
                                        <div class="eg-how-work-text appeight-headline pera-content">
                                            <h3>Choose Market &amp; Play</h3>
                                            <p class="fw-bold text-black">Pick your favorite market, place your bids, and track instant live results on Krishna.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="how-work-mockup position-relative wow fadeFromUp" data-wow-delay="600ms" data-wow-duration="1500ms">
                            <div class="hw-mockup-img">
                                <img class="lazyload" src="<?php echo base_url(); ?>assets/img/starmatka.png" alt="How to install Krishna Online for online Game?">
                            </div>
                            <div class="hw-shape1 position-absolute" data-parallax='{"x" : 40}'><img class="lazyload" src="<?php echo base_url(); ?>assets/img/fc1.png" alt="Krishna Online Krishna Online"></div>
                            <div class="hw-shape2 position-absolute" data-parallax='{"x" : -30}'><img class="lazyload" src="<?php echo base_url(); ?>assets/img/fc2.png" alt="Krishna Online download"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <!-- End  of How work  section
        ============================================= -->   

        <!-- Start of App Download  section
        ============================================= -->
        <section id="ei-appdownload" class="ei-appdownload-section position-relative" data-background="asset/assets/img/app-landing/background/appbg1.png">
            <div class="container">
                <div class="ei-appdownload-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="ei-app-mockup-img  wow fadeFromRight" data-wow-delay="300ms" data-wow-duration="1500ms">
                                <img class="lazyload" src="<?php echo base_url(); ?>assets/img/amu1.png" alt="Krishna Krishna Online Result Online">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="ei-app-down-text wow fadeFromLeft" data-wow-delay="600ms" data-wow-duration="1500ms">
                                <div class="eight-section-title appeight-headline pera-content text-left">
                                    <span class="eg-title-tag">
                                        Krishna App Games<i class="square-shape"><i></i><i></i><i></i><i></i></i>
                                    </span>
                                    <h2>Krishna <br>
                                        <span>ONLINE GAME PLAY</span>
                                    </h2>
                                </div>
                                <!-- /title -->
                                <div class="row">
									<div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
									   <div class="pr-mark-feature-innerbox position-relative headline pera-content">
											<div class="pr-mark-feature-inner-icon d-flex align-items-center justify-content-center  position-absolute">
												<i class="fa fa-check"></i>
											</div>
											<div class="pr-mark-feature-inner-text">
												<h3><a href="#">Single Digit</a></h3>
											</div>
										</div>
									</div>
									<div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
									   <div class="pr-mark-feature-innerbox position-relative headline pera-content">
											<div class="pr-mark-feature-inner-icon d-flex align-items-center justify-content-center  position-absolute">
												<i class="fa fa-check"></i>
											</div>
											<div class="pr-mark-feature-inner-text">
												<h3><a href="#">Jodi</a></h3>
											</div>
										</div>
									</div>
									<div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
									   <div class="pr-mark-feature-innerbox position-relative headline pera-content">
											<div class="pr-mark-feature-inner-icon d-flex align-items-center justify-content-center  position-absolute">
												<i class="fa fa-check"></i>
											</div>
											<div class="pr-mark-feature-inner-text">
												<h3><a href="#">Single Pana</a></h3>
											</div>
										</div>
									</div>
									<div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
									   <div class="pr-mark-feature-innerbox position-relative headline pera-content">
											<div class="pr-mark-feature-inner-icon d-flex align-items-center justify-content-center  position-absolute">
												<i class="fa fa-check"></i>
											</div>
											<div class="pr-mark-feature-inner-text">
												<h3><a href="#">Double pana</a></h3>
											</div>
										</div>
									</div>
									<div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
									   <div class="pr-mark-feature-innerbox position-relative headline pera-content">
											<div class="pr-mark-feature-inner-icon d-flex align-items-center justify-content-center  position-absolute">
												<i class="fa fa-check"></i>
											</div>
											<div class="pr-mark-feature-inner-text">
												<h3><a href="#">Triple Pana</a></h3>
											</div>
										</div>
									</div>
									<div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
									   <div class="pr-mark-feature-innerbox position-relative headline pera-content">
											<div class="pr-mark-feature-inner-icon d-flex align-items-center justify-content-center  position-absolute">
												<i class="fa fa-check"></i>
											</div>
											<div class="pr-mark-feature-inner-text">
												<h3><a href="#">Sangam Half</a></h3>
											</div>
										</div>
									</div>
									<div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
									   <div class="pr-mark-feature-innerbox position-relative headline pera-content">
											<div class="pr-mark-feature-inner-icon d-flex align-items-center justify-content-center  position-absolute">
												<i class="fa fa-check"></i>
											</div>
											<div class="pr-mark-feature-inner-text">
												<h3><a href="#">Sangam Full</a></h3>
											</div>
										</div>
									</div>
								</div>
                               
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="ei-appdownloaad-shape app-shape1" data-parallax='{"y" : -100}'><img class="lazyload" src="<?php echo base_url(); ?>assets/img/apps1.png" alt="Krishna Online rajdhani game"></div>
            <div class="ei-appdownloaad-shape app-shape2" data-parallax='{"x" : -120}'><img class="lazyload" src="<?php echo base_url(); ?>assets/img/apps2.png" alt="download"></div>
            <div class="ei-appdownloaad-shape app-shape3" data-parallax='{"y" : -100}'><img class="lazyload" src="<?php echo base_url(); ?>assets/img/apps3.png" alt="Krishna Online Krishna"></div>
        </section>
    <!-- End of App Download section
        ============================================= -->   

    <!-- Start of Experience section
        ============================================= -->	
 <section id="dia-about" class="newbg saas_two_service_section">
    <div class="container">
        <div class="saas_two_section_title saas2-headline text-center">
            <span class="title_tag">Live Market Updates</span>
                <h2>Krishna<br> <span>ONLINE PLAY RESULT</span></h2>
        </div>
        <!-- /section title -->
        <div class="service_content">
            <div class="row">
                <!-- /service-content -->
                    <?php while ($row = mysqli_fetch_array($sff)) { ?>
                <div class="col-lg-6 col-md-12  wow fadeFromUp" data-wow-delay="0ms" data-wow-duration="1500ms">
                    <div class="service_content_box relative-position">
                        <div class="d-flex">
                            <a href="#">
                                <img  src="<?php echo base_url(); ?>assets/img/open-clock-icon.jpg"><?php echo $row['open_time']; ?><br>
                                <img  src="<?php echo base_url(); ?>assets/img/close-clock-icon.jpg"><?php echo $row['close_time']; ?></a>
                                <a href="#" class="ml-auto"><img src="<?php echo base_url(); ?>assets/img/message-icon.jpg"><?php echo $cur_date_1; ?>
                            </a>
                        </div>
		
                        <div class="service_text_box saas2-headline pera-content">
                            <h3 class="text-center"><?php echo $row['game_name']; ?></h3>
                            <?php $open_number="***";
                            $close_number="***";
                            $close_result="*";
                            $open_result="*";?>
                                <?php 
                                $sql1="SELECT tb_game_result_history.* FROM `tb_game_result_history` WHERE result_date ='".$cur_date."' AND game_id='".$row['game_id']."'";
                                                     $sff1 = mysqli_query($conn, $sql1);
                                                     while( $row1=mysqli_fetch_array($sff1)){ ?>

                                                                         
                                                   <?php    if($row1['open_number']!='') {
                                                   $open_number = $row1['open_number'];
                                                            $open_num=$row1['open_number'][0]+$row1['open_number'][1]+$row1['open_number'][2];
                                                            if($open_num<10)
                                                                    $open_result =$open_num;
                                                                if($open_num>9)
                                                                $open_result=$open_num%10;
                                                    }else{
                                                        $open_result="*";
                                                    }
                                                                          
                                                        if($row1['close_number']!='') {
                                                        $close_number=$row1['close_number'];
                                                        $close_num=$row1['close_number'][0]+$row1['close_number'][1]+$row1['close_number'][2];
                                                            if($close_num<10)
                                                                $close_result=$close_num;
                                                            if($close_num>9)
                                                                $close_result=$close_num%10;
                                                    }else{
                                                    $close_result="*";
                                                    } 
                                                    
                                                    ?>
                                                    <?php } ?>
                                                     
                            <div class="d-flex">
                                <div class="">
                    								
                                                    
                    								
									<p class="result-label">Open Result </p>
                                        <div class="price-box text-center position-relative">
											
                                                <?php echo $open_number; ?>
                                        </div>
                                </div>
								<div class="ml-auto">
										<p class="result-label">Jodi Number </p>
                                        <div class="price-box text-center position-relative">
                                            <?php   echo "$open_result"."$close_result"; ?>
                                        </div> 
                                </div>
								<div class="ml-auto">
										<p class="result-label">Close Result </p>
										<div class="price-box text-center position-relative">
											<?php echo $close_number; ?>
										</div>
                    			</div>
							</div>
								
                           
                        </div>			 
                    </div>
		  	
                                   
                </div>
                <?php    } ?>
            </div>
        </div>
        <div class="service_read_more text-center">
            <a href="<?php echo base_url('app/krishna.apk'); ?>?v=6" download="Krishna.apk">Download Krishna App Now</a>
        </div>
    </div>    
</section>



    <!-- End of Experience section
        ============================================= -->

  

    <!-- Start of testimonial section
        ============================================= -->
        <section id="dia-testimonial" class="dia-testimonial-section position-relative">
            <div class="tst-side-shape position-absolute" data-parallax='{"y" : 50}'> <img class="lazyload" src="<?php echo base_url(); ?>assets/img/tsts1.png" alt="matka result"></div>
            <div class="container">
                <div class="dia-section-title text-center text-capitalize dia-headline">
                    <h2 class="text-black">GAME TIME TABLE</h2>
                </div>
                <div  class="dia-testimonial_slider-area position-relative">
                    <div class="test-shape1 position-absolute wow fadeFromRight" data-wow-delay="300ms" data-wow-duration="1500ms"> <img class="lazyload" src="<?php echo base_url(); ?>assets/img/tbg1.png" alt="Krishna Online Krishna game"></div>
                    <div class="test-shape2 position-absolute wow fadeFromLeft" data-wow-delay="300ms" data-wow-duration="1500ms"> <img class="lazyload" src="<?php echo base_url(); ?>assets/img/tbg2.png" alt="Krishna Krishna Online Game"></div>
                    <div id="dia-testimonial_slide" class="carousel slide" data-ride="carousel" >
                       
                        <div class="carousel_preview">
                            <div class="carousel-inner relative-position">
                                <div class="carousel-item active">
                                    <div class="dia-testimonial_content">
                                       <div class="row">
            <div class="col-lg-12">
            <div class="table-responsive time-table">
                <table class="table table-striped">
							<tbody>
								<tr>
									<th>Market</th>
									<th>open</th>
									<th>close</th>
									<th>Results</th>
								 </tr>
								 								<tr>
									<td>Krishna SAVERA</td>
									<td>09:30 AM</td>
									<td>11:00 AM</td>
									<td><a href="#" >View Chart</a></td>
								</tr>
																<tr>
									<td>MILAN MORNING</td>
									<td>10:10 AM</td>
									<td>11:15 AM</td>
									<td><a href="#" >View Chart</a></td>
								</tr>
																<tr>
									<td>Krishna MORNING</td>
									<td>10:55 AM</td>
									<td>11:55 AM</td>
									<td><a href="#" >View Chart</a></td>
								</tr>
																<tr>
									<td>MADHUR MORNING</td>
									<td>11:25 AM</td>
									<td>12:25 PM</td>
									<td><a href="#" >View Chart</a></td>
								</tr>
																<tr>
									<td>SRIDEVI</td>
									<td>11:30 AM</td>
									<td>12:30 PM</td>
									<td><a href="#" >View Chart</a></td>
								</tr>
																<tr>
									<td>TIME BAZAR</td>
									<td>12:50 PM</td>
									<td>01:50 PM</td>
									<td><a href="#" >View Chart</a></td>
								</tr>
																<tr>
									<td>MADHUR DAY</td>
									<td>01:20 PM</td>
									<td>02:20 PM</td>
									<td><a href="#" >View Chart</a></td>
								</tr>
																<tr>
									<td>NEW Krishna</td>
									<td>01:30 PM</td>
									<td>02:30 PM</td>
									<td><a href="#" >View Chart</a></td>
								</tr>
																<tr>
									<td>RAJDHANI DAY</td>
									<td>2:55 PM</td>
									<td>4:55 PM</td>
									<td><a href="#" >View Chart</a></td>
								</tr>
																<tr>
									<td>MILAN DAY</td>
									<td>03:00 PM</td>
									<td>05:00 PM</td>
									<td><a href="#" >View Chart</a></td>
								</tr>
																<tr>
									<td>SUPREME DAY</td>
									<td>03:25 PM</td>
									<td>05:25 PM</td>
									<td><a href="#" >View Chart</a></td>
								</tr>
																<tr>
									<td>Krishna</td>
									<td>04:00 PM</td>
									<td>06:00 PM</td>
									<td><a href="#" >View Chart</a></td>
								</tr>
																<tr>
									<td>TIGER BAZAR</td>
									<td>06:30 PM</td>
									<td>07:30 PM</td>
									<td><a href="#" >View Chart</a></td>
								</tr>
																<tr>
									<td>SRIDEVI NIGHT</td>
									<td>6:55 PM</td>
									<td>7:55 PM</td>
									<td><a href="#" >View Chart</a></td>
								</tr>
																<tr>
									<td>NEW MAIN MUMBAI</td>
									<td>08:10 PM</td>
									<td>09:10 PM</td>
									<td><a href="#" >View Chart</a></td>
								</tr>
																<tr>
									<td>MADHUR NIGHT</td>
									<td>08:25 PM</td>
									<td>10:25 PM</td>
									<td><a href="#" >View Chart</a></td>
								</tr>
																<tr>
									<td>SUPREME NIGHT</td>
									<td>8:35 PM</td>
									<td>10:35 PM</td>
									<td><a href="#" >View Chart</a></td>
								</tr>
																<tr>
									<td>MILAN NIGHT</td>
									<td>8:50 PM</td>
									<td>10:50 PM</td>
									<td><a href="#" >View Chart</a></td>
								</tr>
																<tr>
									<td>RAJDHANI NIGHT</td>
									<td>09:20 PM</td>
									<td>11:35 PM</td>
									<td><a href="#" >View Chart</a></td>
								</tr>
																<tr>
									<td>Krishna NIGHT</td>
									<td>09:20 PM</td>
									<td>11:20 PM</td>
									<td><a href="#" >View Chart</a></td>
								</tr>
																<tr>
									<td>MAIN BAZAR</td>
									<td>09:35 PM</td>
									<td>11:50 PM</td>
									<td><a href="#" >View Chart</a></td>
								</tr>
																								
															</tbody>
						</table>
					</div>
				</div>
				</div>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </section>
    <!-- End of testimonial section
        ============================================= --> 

    <!-- Start of blog section
        ============================================= -->
        <section id="ei-faq" class="ei-faq-section position-relative">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="ei-faq-content">
                            <div class="ei-title-faq pera-content">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="eight-section-title appeight-headline pera-content text-center">
                                            <span class="eg-title-tag">
                                                Frequently asked Question<i class="square-shape"><i></i><i></i> <i></i><i></i></i>
                                            </span>
                                            <h2>Learn about features
                                                <span>from FAQ!</span></h2>
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>
                                <!-- /title -->
                                <div class="ei-faq-queans">
                                    <div class="accordion" id="accordionExample">
                                        <div class="ei-faq faq_bg">
                                            <div class="ei-faq-header" id="headingOne">
                                                <button class="" data-toggle="collapse" data-target="#collapseOne" aria-controls="collapseOne">
                                                    What is Krishna Online Matka?
                                                </button>
                                            </div>
                                            <div id="collapseOne" class="collapse show" data-parent="#accordionExample">
                                                <div class="ei-faq-body">
                                                    Krishna is an online Matka gaming and live results platform where users can check real-time market charts, view game rates, and participate in Main Market, Starline, and Gali Disawar games directly from the Krishna Android app.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="ei-faq">
                                            <div class="ei-faq-header" id="headingtwo">
                                                <button class="collapsed" data-toggle="collapse" data-target="#collapsetwo" aria-controls="collapsetwo">
                                                   How do I download and register on the Krishna app?
                                                </button>
                                            </div>
                                            <div id="collapsetwo" class="collapse" data-parent="#accordionExample">
                                                <div class="ei-faq-body">
                                                    Click the Download button at the top of this website to download the official Krishna APK for free. Install the app, enter your name, mobile number, password, and 4-digit security PIN to start using Krishna immediately.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="ei-faq">
                                            <div class="ei-faq-header" id="headingthree">
                                                <button class="collapsed" data-toggle="collapse" data-target="#collapsethree" aria-controls="collapsethree">
                                                    Which markets are available on Krishna?
                                                </button>
                                            </div>
                                            <div id="collapsethree" class="collapse" data-parent="#accordionExample">
                                                <div class="ei-faq-body">
                                                    Krishna offers all major daily markets including Kalyan, Milan Day, Milan Night, Madhur Morning, Madhur Day, Madhur Night, Rajdhani Day, Rajdhani Night, Supreme Day, Main Bazar, along with Starline and Gali Disawar markets.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="ei-faq">
                                            <div class="ei-faq-header" id="headingfourtype">
                                                <button class="collapsed" data-toggle="collapse" data-target="#collapsefourtype" aria-controls="collapsefour">
                                                    What game types can I play on Krishna?
                                                </button>
                                            </div>
                                            <div id="collapsefourtype" class="collapse" data-parent="#accordionExample">
                                                <div class="ei-faq-body">
                                                    Krishna supports all popular Matka game formats:
													<ul>
													<li><strong>Single Digit:</strong> Pick any single digit between 0 and 9.</li>
													<li><strong>Jodi / Pair:</strong> Pick a two-digit pair from 00 to 99.</li>
													<li><strong>Single, Double &amp; Triple Pana:</strong> Choose three-digit combinations for Open or Close sessions.</li>
													<li><strong>Half Sangam &amp; Full Sangam:</strong> Combine Open/Close digits and panas for higher payouts.</li>
													</ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="ei-faq">
                                            <div class="ei-faq-header" id="headingfour">
                                                <button class="collapsed" data-toggle="collapse" data-target="#collapsefour" aria-controls="collapsefour">
                                                    How fast are results updated on Krishna?
                                                </button>
                                            </div>
                                            <div id="collapsefour" class="collapse" data-parent="#accordionExample">
                                                <div class="ei-faq-body">
													<ul>
													<li>Open, Jodi, and Close results are published live on both the Krishna website and the Krishna mobile app as soon as each market declares its result.</li>
													</ul>
                                                </div>
                                            </div>
                                        </div>


<!--<div class="ei-faq">
    <div class="ei-faq-header" id="headingfourking">
        <button class="collapsed" data-toggle="collapse" data-target="#collapsefourking" aria-controls="collapsefour">
            Who is the real Matka King?
        </button>
    </div>
    <div id="collapsefourking" class="collapse" data-parent="#accordionExample">
        <div class="ei-faq-body">
            
            <ul>
            <li>
            Ratan Khatri is known as the Matka King and he controlled the nationwide illegal gambling networks between 1960 to 1990. He had many international connections and hundreds of punters and dealers spawned across the globe. 
            </li>
            </ul>
        </div>
    </div>
</div>
        -->                            </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <span class="ei-faq-shape fq-shape-style1" data-parallax='{"x" : 50}'><!--<img class="lazyload" src="<?php echo base_url(); ?>assets/img/fq-shape1.png" alt="About Krishna Online Game">--></span>
                <span class="ei-faq-shape fq-shape-style2"><img class="lazyload" src="<?php echo base_url(); ?>assets/img/fq-shape2.png" alt=""></span>
                <span class="ei-faq-shape fq-shape-style6"><img class="lazyload" src="<?php echo base_url(); ?>assets/img/fq-shape6.png" alt="Krishna"></span>
                
                
                </section>
    <!-- End of Blog section
        ============================================= -->  

    <!-- Start of newslatter section
        ============================================= -->                  
        <section id="dia-newslatter" class="dia-newslatter-section position-relative">
            
            <div class="newslatter-shape position-absolute n-shape2" data-parallax='{"x" : -30}'><img class="lazyload" src="<?php echo base_url(); ?>assets/img/nv2.png" alt="Krishna result"></div>
            
            <div class="newslatter-shape position-absolute n-shape4" data-parallax='{"y" : 30}'><img class="lazyload" src="<?php echo base_url(); ?>assets/img/nv4.png" alt="Krishna"></div>
            <div class="newslatter-shape position-absolute n-shape6" data-parallax='{"x" : -30}'><img class="lazyload" src="<?php echo base_url(); ?>assets/img/nv6.png" alt=""></div>
            <div class="container">
                <div class="dia-newslatter-content">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="dia-newslatter-text dia-headline pera-content">
                                <h3 class="text-black">DISCLAIMER</h3>
                                <p class="text-black fw-bold">We strictly recommend you to please visit and browse this site on your own risk. All the information available here is strictly for informational purposes and based on astrology and numerology calculations. We are no way associated or affiliated with any illegal Matka business. We abide by rules and regulations of the regions where you are accessing the website. May be it is illegal or banned in your region. If you are using our website despite ban, you will be solely responsible for the damage or loss occurred or legal action taken. Please leave our website immediately if you dont like our disclaimer. Copying any information / content posted on the website is strictly prohibited and against the law.</p>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </section>
    <!-- End of newslatter section
        ============================================= --> 

    <!-- Start of Footer  section
        ============================================= -->
        <section id="dia-footer" class="bg-black dia-footer-section position-relative">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="dia-footer-widget pera-content dia-headline clearfix">
                            <div class="dia-footer-logo">
                                <img class="lazyload" src="<?php echo base_url(); ?>assets/img/logo-2.png?v=2" alt="Krishna">
                            </div>
                            
                           
                        </div>
                    </div>
                    <div class="col-lg-4"></div>
                    
                    <div class="col-lg-4 text-white" style="position:relative;z-index:2;">
                        <!--<div class="dia-footer-widget dia-headline  ul-li-block clearfix">
                            <h3 class="py-3">Contact:</h3>
                            <h4 class="width:150px;">
                                
                                <i class="fas fa-phone"></i>
                                Call Us: <a href="tel:+919928200665">+91-9928200665</a>
                                <span>(Sat - Thursday)</span>
                            </h4>
                            <div class="download-btn">
                                
                            </div>
                            <div class="dia-footer-social">
                               <a href="https://www.facebook.com/groups/2364703423626623/?ref=share"><i class="fab fa-facebook-f "></i></a>
                                <a href="https://www.youtube.com/channel/UC9UqQLvobvt3_ZiYmu2FYAA/featured"><i class="fab fa-youtube"></i></a>
                                
                                <a href="#"><i class="fab fa-telegram-plane"></i></a>
                                <a href="https://wa.me/9928200665?text=Hello"><i class="fab fa-whatsapp"></i></a>
                                
                            </div>
                        </div>-->
                    </div>
                </div>
            </div>
            <div class="dia-footer-copyright">
                <div class="container">
                    <div class="dia-footer-copyright-content">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="dia-copyright-text pera-content">
                                    <p class="text-white fw-bold">&copy; 2026-27 Krishna Online Matka. All Rights Reserved.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="dia-footer-shape3 position-absolute"><img class="lazyload" src="<?php echo base_url(); ?>assets/img/diamap.png" alt=""></div>
        </section>
      <!-- End of Footer  section
        ============================================= -->       

 <script src="<?php echo base_url(); ?>assets/js/jquery.js"  defer ></script>
 <!-- JavaScript Bundle with Popper -->

        <script src="<?php echo base_url(); ?>assets/js/bootstrap.min.js" defer ></script>
        <script src="<?php echo base_url(); ?>assets/js/jquery.mCustomScrollbar.concat.min.js" defer ></script>
        <script src="<?php echo base_url(); ?>assets/js/popper.min.js" defer ></script>
        <script src="<?php echo base_url(); ?>assets/js/appear-2.js" defer ></script>

        <script src="<?php echo base_url(); ?>assets/js/wow.min.js" defer ></script>
        <script src="<?php echo base_url(); ?>assets/js/jquery.fancybox.js" defer ></script>
        <script src="<?php echo base_url(); ?>assets/js/tilt.jquery.min.js" defer ></script>
        <script src="<?php echo base_url(); ?>assets/js/owl.js" defer ></script>
        <script src="<?php echo base_url(); ?>assets/js/aos.js" defer ></script>
        <script src="<?php echo base_url(); ?>assets/js/slick.js" defer ></script>
        <script src="<?php echo base_url(); ?>assets/js/jquery.barfiller.js" defer ></script>
        <script src="<?php echo base_url(); ?>assets/js/typer-new.js" defer ></script>
        <script src="<?php echo base_url(); ?>assets/js/odometer.js" defer ></script>

        <script src="<?php echo base_url(); ?>assets/js/parallax-scroll.js" defer ></script>
        <script src="<?php echo base_url(); ?>assets/js/script.js" defer ></script>
		
		
		     

        <script src="<?php echo base_url(); ?>assets/js/pagenav.js" defer ></script>
        <script src="<?php echo base_url(); ?>assets/js/bxslider.js" defer ></script>
        <script src="<?php echo base_url(); ?>assets/js/jquery.barfiller.js" defer ></script>
        
        <script src="<?php echo base_url(); ?>assets/js/swiper.min.js" defer ></script>
		
		     
        <script src="https://cdnjs.cloudflare.com/ajax/libs/lodash.js/4.17.21/lodash.min.js" integrity="sha512-WFN04846sdKMIP5LKNphMaWzU7YpMyCU245etK3g/2ARYbPK9Ub18eG+ljU96qKRCWh+quCY7yefSmlkQw1ANQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        
	

<!--	<input type="hidden" id="base_url" value="http://sincar.eu/Krishnastar/Krishna-star-online-landingpage-html/"> -->
	  
   </body>
</html>
     
