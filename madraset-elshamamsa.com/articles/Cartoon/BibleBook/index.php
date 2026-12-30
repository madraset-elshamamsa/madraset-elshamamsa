<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
	<!-- Parts that must be included -->
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
	<meta http-equiv="x-ua-compatible" content="ie=edge" />

	<!-- Icon, thanks to https://realfavicongenerator.net/-->
	<!-- See https://stackoverflow.com/questions/46688663/what-is-the-difference-between-favicon-and-image -->
	<!-- Not sure this is needed, to check removing it if the loading time is high -->
	<link rel="apple-touch-icon" sizes="180x180" href="https://madraset-elshamamsa.com/apple-touch-icon.png">
	<link rel="icon" type="image/png" sizes="32x32" href="https://madraset-elshamamsa.com/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="https://madraset-elshamamsa.com/favicon-16x16.png">
	<link rel="mask-icon" href="https://madraset-elshamamsa.com/safari-pinned-tab.svg" color="#2b5797">
	<meta name="msapplication-TileColor" content="#2b5797">
	<meta name="theme-color" content="#2b5797">
	<link rel="icon" href="https://madraset-elshamamsa.com/favicon.ico" type="image/x-icon" />

	<!-- Custom styles -->
	<link rel="stylesheet" href="https://assets.madraset-elshamamsa.com/static-js-css/shamamsa-mef-common.css" />

	<!-- Google Analytics (GA4) -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-3SSQY9N684"></script>
	<script>
	  window.dataLayer = window.dataLayer || [];
	  function gtag(){dataLayer.push(arguments);}
	  gtag('js', new Date());
	  gtag('config', 'G-3SSQY9N684', {
	    allow_google_signals: false,
	    allow_ad_personalization_signals: false
	  });
	</script>


	<title>كتاب كارتون الكتاب المقدس | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي </title>
	<meta name="keywords" content="كتاب كارتون الكتاب المقدس، كارتون الكتاب المقدس pdf, كارتون الكتاب المقدس interactive">
	<meta name="description" content="كارتون لأهم قصص الكتاب المقدس في صورة كتاب شيّق و ممكن تحميله ك pdf">

	<!-- URL -->
	<meta property="og:url" content="https://madraset-elshamamsa.com/articles/Cartoon/BibleBook/index.php" />

	<!-- Image -->
	<meta property="og:image" content="https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/Back.jpg" />


	<script type="text/javascript" src="https://assets.madraset-elshamamsa.com/third_party/BibleBook/modernizr.2.5.3.min.js"></script>
	<script type="text/javascript" src="https://assets.madraset-elshamamsa.com/third_party/BibleBook/hash.js"></script>
	<link rel="stylesheet" href="/css/cartoon-book.css?v=2">
	<script>if (localStorage.getItem('madraset-theme') === 'dark') document.documentElement.classList.add('cb-night');</script>
</head>

<body class="cb">
	<!-- Body start -->
	<header class="cb-bar">
		<a class="cb-btn" href="/articles/html/Cartoon.php" aria-label="مكتبة الكارتون"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 11.5 12 4l9 7.5M6 9.5V20h12V9.5M10 20v-6h4v6"/></svg></a>
		<h1>كارتون الكتاب المقدس</h1>
		<button type="button" class="cb-btn cb-index"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 6h12M9 12h12M9 18h12M4 6h.01M4 12h.01M4 18h.01"/></svg>الفهرس</button>
	</header>
	<main id="main" style="width: 100%;">
		<div class="container" style="margin-left: auto; margin-right: auto;">
			<div class="flipbook-viewport">
				<div class="container" id="mainContainer">
					<div class="flipbook">
						<!-- Next button -->
						<div ignore="1" class="next-button"></div>
						<!-- Previous button -->
						<div ignore="1" class="previous-button"></div>
						<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/Cover.jpg)" class="hard"></div>
						<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/Back.jpg)">
							<div class="gradient"></div>
						</div>
						<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/Welcome.jpg)" class="welcome" onclick="handleImageClick(event, 'welcome' ,'https://assets.madraset-elshamamsa.com/downloads/articles/Cartoon/BibleBook/BibleBook.pdf');">
							<div class="gradient"></div>
						</div>
						<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/BibleSummary.jpg)" class="moghamra26" onclick="handleImageClick(event,'moghamra26' , 'https://madraset-elshamamsa.com/articles/Ketab/BibleSummary.php');">
							<video autoplay playsinline muted loop poster="https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/BibleSummary.jpg" style="width: 100%;">
								<source src="https://assets.madraset-elshamamsa.com/videos/articles/Cartoon/BibleBook/BibleSummary.mp4" type="video/mp4">
							</video>
						</div>
						<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/Fehres.jpg)" id='fehres0' onclick="handleFehres(event, 'fehres0', 0);">
							<div class="gradient"></div>
						</div>
						<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/Fehres2.jpg)" id='fehres1' onclick="handleFehres(event, 'fehres1', 1);">
							<div class="gradient"></div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</main>
	<nav class="cb-nav" aria-label="صفحات الكتاب">
		<button type="button" class="cb-btn cb-prev" aria-label="الصفحة اللي فاتت"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16M13 5l7 7-7 7"/></svg></button>
		<span class="cb-page" aria-live="polite"></span>
		<button type="button" class="cb-btn cb-next" aria-label="الصفحة الجاية"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 12H4M11 5l-7 7 7 7"/></svg></button>
	</nav>

	<!-- SCRIPTS -->
	<?php include $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>
	<script type="text/javascript">
		var loadQuickly = 0;

		var slowLoad = window.setTimeout(function() {
			loadQuickly = 1;
		}, 5000);

		window.addEventListener('load', function() {
			window.clearTimeout(slowLoad);
		}, false);

		var myPagesImages = [
			0, //'<div style="background-image:url(pages/Cover.jpg)" class="hard"></div>',
			0, //'<div style="background-image:url(pages/Back.jpg)"><div class="gradient"></div></div>',
			0, //'<div style="background-image:url(pages/Welcome.jpg)" class="welcome" onclick="handleImageClick(event, \' welcome\' , \' BibleBook.pdf \');"><div class="gradient"></div></div>',
			'<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/BibleSummary.jpg)" class="moghamra26" onclick="handleImageClick(event,  \' moghamra26 \' , \' https://madraset-elshamamsa.com/articles/Ketab/BibleSummary.php \' );"><video autoplay playsinline muted loop poster="https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/BibleSummary.jpg" style="width: 100%;"><source src="https://assets.madraset-elshamamsa.com/videos/articles/Cartoon/BibleBook/BibleSummary.mp4" type="video/mp4"></video></div>',
			0, //'<div style="background-image:url(pages/Fehres.jpg)" id="fehres0" onclick="handleFehres(event, "fehres0", 0);"><div class="gradient"></div></div>',
			0, //'<div style="background-image:url(pages/Fehres2.jpg)" id="fehres1" onclick="handleFehres(event, "fehres1", 1);"><div class="gradient"></div></div>',
			'<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/1-Creation.jpg)" class="moghamra1" onclick="handleImageClick(event, \' moghamra1 \',\' https://madraset-elshamamsa.com/articles/Ketab/Takwin.php\');"><video autoplay playsinline muted loop poster="https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/1-Creation.jpg" style="width: 100%;"><source src="https://assets.madraset-elshamamsa.com/videos/articles/Cartoon/BibleBook/1-Creation.mp4" type="video/mp4"></video></div>',
			'<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/2-Fall.jpg)" class="moghamra2" onclick="handleImageClick(event,  \' moghamra2 \' , \' https://madraset-elshamamsa.com/articles/Ketab/Fall.php \' );"><video autoplay playsinline muted loop poster="https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/2-Fall.jpg" style="width: 100%;"><source src="https://assets.madraset-elshamamsa.com/videos/articles/Cartoon/BibleBook/2-Fall.mp4" type="video/mp4"></video></div>',
			'<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/3-Noah.jpg)" class="moghamra3" onclick="handleImageClick(event,  \' moghamra3 \' , \' https://madraset-elshamamsa.com/articles/Ketab/Noah.php \' );"><video autoplay playsinline muted loop poster="https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/3-Noah.jpg" style="width: 100%;"><source src="https://assets.madraset-elshamamsa.com/videos/articles/Cartoon/BibleBook/3-Noah.mp4" type="video/mp4"></video></div>',
			'<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/4-Ibrahim.jpg)" class="moghamra4" onclick="handleImageClick(event,  \' moghamra4 \' , \' https://madraset-elshamamsa.com/articles/Ketab/Ibrahim.php \' );"><video autoplay playsinline muted loop poster="https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/4-Ibrahim.jpg" style="width: 100%;"><source src="https://assets.madraset-elshamamsa.com/videos/articles/Cartoon/BibleBook/4-Ibrahim.mp4" type="video/mp4"></video></div>',
			'<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/6-Joseph-1.jpg)" class="moghamra5" onclick="handleImageClick(event,  \' moghamra5 \' , \' https://madraset-elshamamsa.com/articles/Ketab/Youssef-1.php \' );"><video autoplay playsinline muted loop poster="https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/6-Joseph-1.jpg" style="width: 100%;"><source src="https://assets.madraset-elshamamsa.com/videos/articles/Cartoon/BibleBook/6-Joseph-1.mp4" type="video/mp4"></video></div>',
			'<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/7-Joseph-2.jpg)" class="moghamra6" onclick="handleImageClick(event,  \' moghamra6 \' , \' https://madraset-elshamamsa.com/articles/Ketab/Youssef.php \' );"><video autoplay playsinline muted loop poster="https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/7-Joseph-2.jpg" style="width: 100%;"><source src="https://assets.madraset-elshamamsa.com/videos/articles/Cartoon/BibleBook/7-Joseph-2.mp4" type="video/mp4"></video></div>',
			'<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/7-Moses-1.jpg)" class="moghamra7" onclick="handleImageClick(event,  \' moghamra7 \' , \' https://madraset-elshamamsa.com/articles/Ketab/Moses.php \' );"><video autoplay playsinline muted loop poster="https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/7-Moses-1.jpg" style="width: 100%;"><source src="https://assets.madraset-elshamamsa.com/videos/articles/Cartoon/BibleBook/7-Moses-1.mp4" type="video/mp4"></video></div>',
			'<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/Moses2.jpg)" class="moghamra27" onclick="handleImageClick(event,  \' moghamra27 \' , \' https://madraset-elshamamsa.com/articles/Ketab/Moses2.php \' );"><video autoplay playsinline muted loop poster="https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/Moses2.jpg" style="width: 100%;"><source src="https://assets.madraset-elshamamsa.com/videos/articles/Cartoon/BibleBook/Moses2.mp4" type="video/mp4"></video></div>',
			'<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/8-Samuel.jpg)" class="moghamra8" onclick="handleImageClick(event,  \' moghamra8 \' , \' https://madraset-elshamamsa.com/articles/Ketab/Samuel.php \' );"><video autoplay playsinline muted loop poster="https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/8-Samuel.jpg" style="width: 100%;"><source src="https://assets.madraset-elshamamsa.com/videos/articles/Cartoon/BibleBook/8-Samuel.mp4" type="video/mp4"></video></div>',
			'<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/9-David.jpg)" class="moghamra9" onclick="handleImageClick(event,  \' moghamra9 \' , \' https://madraset-elshamamsa.com/articles/Ketab/David.php \' );"><video autoplay playsinline muted loop poster="https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/9-David.jpg" style="width: 100%;"><source src="https://assets.madraset-elshamamsa.com/videos/articles/Cartoon/BibleBook/9-David.mp4" type="video/mp4"></video></div>',
			'<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/10-Daniel.jpg)" class="moghamra10" onclick="handleImageClick(event,  \' moghamra10 \' , \' https://madraset-elshamamsa.com/articles/Ketab/Daniel.php \' );"><video autoplay playsinline muted loop poster="https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/10-Daniel.jpg" style="width: 100%;"><source src="https://assets.madraset-elshamamsa.com/videos/articles/Cartoon/BibleBook/10-Daniel.mp4" type="video/mp4"></video></div>',
			'<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/Astir.jpg)" class="moghamra11" onclick="handleImageClick(event,  \' moghamra11 \' , \' https://madraset-elshamamsa.com/articles/Ketab/Astir.php \' );"><video autoplay playsinline muted loop poster="https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/Astir.jpg" style="width: 100%;"><source src="https://assets.madraset-elshamamsa.com/videos/articles/Cartoon/BibleBook/Astir.mp4" type="video/mp4"></video></div>',
			'<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/Milad.jpg)" class="moghamra15" onclick="handleImageClick(event,  \' moghamra15 \' , \' https://madraset-elshamamsa.com/articles/Ketab/Milad.php \' );"><video autoplay playsinline muted loop poster="https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/Milad.jpg" style="width: 100%;"><source src="https://assets.madraset-elshamamsa.com/videos/articles/Cartoon/BibleBook/Milad.mp4" type="video/mp4"></video></div>',
			'<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/Tagreba.jpg)" class="moghamra12" onclick="handleImageClick(event,  \' moghamra12 \' , \' https://madraset-elshamamsa.com/articles/Ketab/Tagreba.php \' );"><video autoplay playsinline muted loop poster="https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/Tagreba.jpg" style="width: 100%;"><source src="https://assets.madraset-elshamamsa.com/videos/articles/Cartoon/BibleBook/Tagreba.mp4" type="video/mp4"></video></div>',
			'<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/Maw3eza.jpg)" class="moghamra13" onclick="handleImageClick(event,  \' moghamra13 \' , \' https://madraset-elshamamsa.com/articles/Ketab/Maw3eza.php \' );"><video autoplay playsinline muted loop poster="https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/Maw3eza.jpg" style="width: 100%;"><source src="https://assets.madraset-elshamamsa.com/videos/articles/Cartoon/BibleBook/Maw3eza.mp4" type="video/mp4"></video></div>',
			'<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/Eshba3ElGomo3.jpg)" class="moghamra16" onclick="handleImageClick(event,  \' moghamra16 \' , \' https://madraset-elshamamsa.com/articles/Ketab/Eshba3ElGomo3.php \' );"><video autoplay playsinline muted loop poster="https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/Eshba3ElGomo3.jpg" style="width: 100%;"><source src="https://assets.madraset-elshamamsa.com/videos/articles/Cartoon/BibleBook/Eshba3ElGomo3.mp4" type="video/mp4"></video></div>',
			'<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/Maflog.jpg)" class="moghamra14" onclick="handleImageClick(event,  \' moghamra14 \' , \' https://madraset-elshamamsa.com/articles/Ketab/Maflog.php \' );"><video autoplay playsinline muted loop poster="https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/Maflog.jpg" style="width: 100%;"><source src="https://assets.madraset-elshamamsa.com/videos/articles/Cartoon/BibleBook/Maflog.mp4" type="video/mp4"></video></div>',
			'<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/7adElSa3af.jpg)" class="moghamra21" onclick="handleImageClick(event,  \' moghamra21 \' , \' https://madraset-elshamamsa.com/articles/Ketab/7adElSa3af.php \' );"><video autoplay playsinline muted loop poster="https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/7adElSa3af.jpg" style="width: 100%;"><source src="https://assets.madraset-elshamamsa.com/videos/articles/Cartoon/BibleBook/7adElSa3af.mp4" type="video/mp4"></video></div>',
			'<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/ElSalib.jpg)" class="moghamra22" onclick="handleImageClick(event,  \' moghamra22 \' , \' https://madraset-elshamamsa.com/articles/Ketab/ElSalib.php \' );"><video autoplay playsinline muted loop poster="https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/ElSalib.jpg" style="width: 100%;"><source src="https://assets.madraset-elshamamsa.com/videos/articles/Cartoon/BibleBook/ElSalib.mp4" type="video/mp4"></video></div>',
			'<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/ElQiama.jpg)" class="moghamra23" onclick="handleImageClick(event,  \' moghamra23 \' , \' https://madraset-elshamamsa.com/articles/Ketab/ElQiama.php \' );"><video autoplay playsinline muted loop poster="https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/ElQiama.jpg" style="width: 100%;"><source src="https://assets.madraset-elshamamsa.com/videos/articles/Cartoon/BibleBook/ElQiama.mp4" type="video/mp4"></video></div>',
			'<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/7lolElRo7ElQodos.jpg)" class="moghamra24" onclick="handleImageClick(event,  \' moghamra24 \' , \' https://madraset-elshamamsa.com/articles/Ketab/moghamra24.php \' );"><video autoplay playsinline muted loop poster="https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/7lolElRo7ElQodos.jpg" style="width: 100%;"><source src="https://assets.madraset-elshamamsa.com/videos/articles/Cartoon/BibleBook/7lolElRo7ElQodos.mp4" type="video/mp4"></video></div>',
			'<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/Cornelius.jpg)" class="moghamra25" onclick="handleImageClick(event,  \' moghamra25 \' , \' https://madraset-elshamamsa.com/articles/Ketab/Cornelius.php \' );"><video autoplay playsinline muted loop poster="https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/Cornelius.jpg" style="width: 100%;"><source src="https://assets.madraset-elshamamsa.com/videos/articles/Cartoon/BibleBook/Cornelius.mp4" type="video/mp4"></video></div>',
			'<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/Boules.jpg)" class="moghamra20" onclick="handleImageClick(event,  \' moghamra20 \' , \' https://madraset-elshamamsa.com/articles/Ketab/Boules.php \' );"><video autoplay playsinline muted loop poster="https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/Boules.jpg" style="width: 100%;"><source src="https://assets.madraset-elshamamsa.com/videos/articles/Cartoon/BibleBook/Boules.mp4" type="video/mp4"></video></div>',
			'<div style="background-image:url(https://assets.madraset-elshamamsa.com/images/articles/Cartoon/BibleBook/FinalPage.jpg)"></div>'
		];

		function downloadBook(e) {
			var rect = document.getElementById(id).getBoundingClientRect();
			if ((rect.bottom - e.pageY < 0.08 * rect.height) &&
				(e.pageX > rect.left + rect.width * 0.34) &&
				(e.pageX < rect.right - rect.width * 0.34))
				window.location.href = link;
		}

		function handleFehres(e, divId, id) {
			var offsetHright = 400;
			var imageHeight = 1594;
			var offsetPercent = offsetHright / imageHeight;
			var lineHeight = 140;
			var lineScaled = lineHeight / imageHeight;
			var fehres = [
				[7, 8, 9,
					10, 11, 12,
					0, 13, 0,
					13, 14, 0,
					0, 15, 0,
					15, 16, 0,
					17, 17, 0,
					18, 18, 0
				],
				[19, 20, 21,
					22, 23, 24,
					25, 26, 0,
					0, 27, 0,
					27, 28, 29
				]
			];
			var rect = document.getElementById(divId).getBoundingClientRect();
			if (e.clientY - rect.top > offsetPercent * rect.height) {
				var chosenId = (e.clientY - rect.top - offsetPercent * rect.height) / (lineScaled * rect.height);
				var row = Math.floor(chosenId) * 3;
				if (e.pageX >= rect.left + rect.width * 0.666) {
					$('.flipbook').turn('page', fehres[id][row]);
				} else if (e.pageX >= rect.left + rect.width * 0.333) {
					$('.flipbook').turn('page', fehres[id][row + 1]);
				} else {
					$('.flipbook').turn('page', fehres[id][row + 2]);
				}

			}
		}

		function handleImageClick(e, id, link) {
			var rects = document.getElementsByClassName(id);
			var rect = rects[0].getBoundingClientRect();
			if ((rect.bottom - e.pageY < 0.08 * rect.height) &&
				(e.pageX > rect.left + rect.width * 0.34) &&
				(e.pageX < rect.right - rect.width * 0.34))
				window.location.href = link;
		}

		// Arrows
		$(document).keydown(function(e) {
			var previous = 37,
				next = 39;
			switch (e.keyCode) {
				case previous:
					$('.flipbook').turn('previous');
					break;
				case next:
					$('.flipbook').turn('next');
					break;
			}

		});

		function loadApp() {

			var myHeight = getBrowserHeight() - document.querySelector(".cb-bar").offsetHeight - document.querySelector(".cb-nav").offsetHeight - 16;
			var myWidth = (myHeight / 1.4);
			var nbPages = 30;
			var myDisplay = 'single';

			if (myWidth > document.getElementById("mainContainer").offsetWidth) {
				myWidth = document.getElementById("mainContainer").offsetWidth;
				myHeight = myWidth * 1.4;
			} else {
				if (document.getElementById("mainContainer").offsetWidth > 2 * myHeight / 1.4) {
					myWidth = myWidth * 2;
					myDisplay = 'double';
				}
			}
			myWidth = myWidth - 20;
			myHeight = myHeight - 20;

			// Create the flipbook
			$('.flipbook').turn({
				// Width
				width: myWidth,
				// Height
				height: myHeight,
				// Enable gradients
				gradients: true,
				elevation: 50,
				acceleration: true,
				autoCenter: true,
				direction: 'rtl',
				display: myDisplay,
				pages: nbPages,
				when: {
					turned: function(e, page, view) {
						var shown = view.filter(Boolean);
						document.querySelector('.cb-page').textContent = shown.join(' - ') + ' / ' + nbPages;
						document.querySelector('.cb-prev').disabled = page <= 1;
						document.querySelector('.cb-next').disabled = shown.indexOf(nbPages) > -1;
					},
					missing: function(e, pagesI) {

						var book = $(this);
						var id, pages = book.turn('pages');

						for (var i = 0; i < pagesI.length; i++) {
							var page = pagesI[i];
							if (loadQuickly)
								myPagesImages[page - 1] = myPagesImages[page - 1].replace(".gif", ".jpg");
							if (!book.turn('hasPage', page)) {
								var element = $(myPagesImages[page - 1]);

								if (book.turn('addPage', element, page)) {
									$('.flipbook .p' + page).html(myPagesImages[page - 1]);
								}
								/*var element = $('<div />',
									{'class': 'own-size',
										css: {width: 460, height: 582}
									}).
									html('<div class="loader"></div>');*/

								/*if (book.turn('addPage', element, page)) {
									loadPage(page);
								}*/
							}
						}
					}
				}
			});
			$('.flipbook').turn('page', 3);
			$('.flipbook').turn('peel', 'tl');

			$('.cb-next').on('click', function() { $('.flipbook').turn('next'); });
			$('.cb-prev').on('click', function() { $('.flipbook').turn('previous'); });
			$('.cb-index').on('click', function() { $('.flipbook').turn('page', 5); });

			// Events for the next button

			$('.next-button').bind($.mouseEvents.over, function() {

				$(this).addClass('next-button-hover');

			}).bind($.mouseEvents.out, function() {

				$(this).removeClass('next-button-hover');

			}).bind($.mouseEvents.down, function() {

				$(this).addClass('next-button-down');

			}).bind($.mouseEvents.up, function() {

				$(this).removeClass('next-button-down');

			}).click(function() {

				$('.flipbook').turn('previous');

			});

			// Events for the next button

			$('.previous-button').bind($.mouseEvents.over, function() {

				$(this).addClass('previous-button-hover');

			}).bind($.mouseEvents.out, function() {

				$(this).removeClass('previous-button-hover');

			}).bind($.mouseEvents.down, function() {

				$(this).addClass('previous-button-down');

			}).bind($.mouseEvents.up, function() {

				$(this).removeClass('previous-button-down');

			}).click(function() {

				$('.flipbook').turn('next');

			});

		}

		function getBrowserHeight() {
			var myHeight = 0;
			if (typeof(window.innerWidth) == 'number') {
				//Non-IE
				myHeight = window.innerHeight;
			} else if (document.documentElement && (document.documentElement.clientWidth || document.documentElement.clientHeight)) {
				//IE 6+ in 'standards compliant mode'
				myHeight = document.documentElement.clientHeight;
			} else if (document.body && (document.body.clientWidth || document.body.clientHeight)) {
				//IE 4 compatible
				myHeight = document.body.clientHeight;
			}
			return myHeight;
		}


		// Load the HTML4 version if there's not CSS transform

		yepnope({
			test: Modernizr.csstransforms,
			yep: ['https://assets.madraset-elshamamsa.com/third_party/BibleBook/turn.js'],
			nope: ['https://assets.madraset-elshamamsa.com/third_party/BibleBook/turn.html4.min.js'],
			both: ['https://assets.madraset-elshamamsa.com/third_party/BibleBook/basic.css'],
			complete: loadApp
		});
	</script>

</body>

</html>