  
    <div class="top">
      <!--top버튼-->
      <a id="topBtn" href="#"><img src="../images/common/top-w.png"></a>
      <a id="topBtnm" href="#"><img src="../images/common/top-wM.png" /></a>
    </div> <!--//top-->
    
  
    
    <footer>
      <div class="inner">
        <h2><img src="../images/common/logo_blue.png" alt="로고"></h1>
          <ul class="footer_navi">
            <li><a href="#">사이트맵</a></li>
            <li><a href="#">개인정보처리방침</a></li>
            <li><a href="#">이메일수집거부</a></li>
            <li><a href="#">고객센터</a></li>
          </ul>
  
          <div class="copy_area">
            <p class="address">04548 서울특별시 중구 을지로 170 ㈜대우건설 <br><span>대표번호 : 02-2288-3114</span></p>
            <p class="copy">Copyright © DAEWOO ENGINEERING & CONSTRUCTION Co., Ltd. All rights reserved.</p>
          </div>
  
          <ul class="footer_logo">
            <li><a href="#"><img src="../images/common/prugio_logo.png" alt="푸르지오"></a></li>
            <li><a href="#"><img src="../images/common/summit_logo.png" alt="써밋"></a></li>
            <li><a href="#"><img src="../images/common/ob_logo.png" alt="사랑방"></a></li>
          </ul>
  
      </div>
    </footer>
  
    
    <script src='../js/build/scrollanim.js'></script>
    <!-- top -->
    <script>
      $(function () {
        $(window).scroll(function () {
          if ($(this).scrollTop() > 200) {
            $('#topBtn').fadeIn();
          }
          else { $('#topBtn').fadeOut(); }
        });
        $("#topBtn").click(function () {
          $('html, body').animate({ scrollTop: 0 }, 400);
          return false;
        });
      });
    </script>
    <script>
      $(function () {
        $(window).scroll(function () {
          if ($(this).scrollTop() > 200) {
            $('#topBtnm').fadeIn();
          }
          else { $('#topBtnm').fadeOut(); }
        });
        $("#topBtnm").click(function () {
          $('html, body').animate({ scrollTop: 0 }, 400);
          return false;
        });
      });
    </script>
  
  
  </body>
  
  </html>