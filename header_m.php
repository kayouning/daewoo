<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>header모바일</title>

	<!-- Font -->
	<link href="https://cdn.jsdelivr.net/gh/sun-typeface/SUIT/fonts/static/woff2/SUIT.css" rel="stylesheet">

	<link rel="stylesheet" href="./css/import.css">

	<style type="text/css">
		* {
			box-sizing: border-box;
			-moz-box-sizing: border-box;
			-webkit-box-sizing: border-box;
		}

		body {
			background: #fff;
		}

		.m-content {
			width: 100%;
			margin: 0px auto;
			height: 100%;
		}

		#m-demo-list a {
			overflow: hidden;
			text-overflow: ellipsis;
			-o-text-overflow: ellipsis;
			white-space: nowrap;
			width: 100%;
		}
	</style>

	<script src="./js/jquery-1.11.2.min.js" type="text/javascript"></script>
	<script src="./js/jquery-accordion-menu.js" type="text/javascript"></script>


	<script type="text/javascript">
		jQuery(document).ready(function () {
			jQuery("#m-jquery-accordion-menu").jqueryAccordionMenu();

		});

		$(function () {
			$("#m-demo-list li").click(function () {
				$("#m-demo-list li.active").removeClass("active")
				$(this).addClass("active");
			})
		})	
	</script>


  <script>
      function exitPage() {
          // 이전 페이지로 이동
          window.history.back();
      }
  </script>

</head>

<body>
	<!--아코디언메뉴-->
	<div class="m-content">
		<!--박스 전체 감싸는부분 -->
		<div id="m-jquery-accordion-menu" class="m-jquery-accordion-menu m-red">

			<div class="m-title">
				<h1 class="m-daewoo"><a href="#"><img src="./images/common/logo_blue.png" alt="m-logo"></a></h1>

				<p class="m-close">
					<button class="m-close-button" onclick="exitPage()">X</button>
					<a href="./login_join_id_pw_zip/login.php" class="m-login"><img src="./images/common/login.png" alt="login"></a>
					<a href="./chaeyong.php" class="m-chaeyong">채용</a>
				</p>
				
			</div>

			<ul id="m-demo-list">

				<!--회사소개-->
				<li><a href="#">회사소개</a>
					<ul class="submenu">
						<li><a href="./company.php">기업정보</a></li>
						<li><a href="./company.php">지속가능경영</a></li>
						<li><a href="./company.php">연구개발</a></li>
						<li><a href="./company.php">투자정보</a></li>
					</ul>
				</li>
				<!--사업분야-->
				<li><a href="#">사업분야</a>
					<ul class="submenu">
						<li><a href="./business.php">토목</a></li>
						<li><a href="./business.php">플랜트</a></li>
						<li><a href="./business.php">건축</a></li>
						<li><a href="./business.php">주택</a></li>
						<li><a href="./business.php">개발</a></li>
					</ul>
				</li>
				<!--홍보센터-->
				<li><a href="#">홍보센터</a>
					<ul class="submenu">
						<li><a href="./board/board_list.php">공고</a></li>
						<li><a href="./marketing.php">정대우가 간다</a></li>
						<li><a href="./marketing.php">브로슈어</a></li>
						<li><a href="./marketing.php">기업정보</a></li>
					</ul>
				</li>

				<!--뉴스룸-->
				<li><a href="#">뉴스룸 </a>
					<ul class="submenu">
						<li><a href="./news.php">대우소식</a></li>
						<li><a href="./news.php">뉴스 </a></li>
					</ul>
				</li>

			</ul><!--//아코디언리스트 끝-->

		</div>
	</div>
</body>

</html>