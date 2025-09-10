<?php
  include "./header.php";
?>

  <section id="N_visual">
    <h2 data-kui-anim=" fadeIn" style="animation-duration: 2s; animation-delay: 0.4s;">
      <span data-kui-anim=" fadeIn" style="animation-duration: 2s; animation-delay: 0.7s;">대우소식</span>Daewoo News
    </h2>
  </section>


  <section id="News01">
    <div class="inner">
      <div class="swiper-container">
        <div class="swiper-wrapper">

          <div class="swiper-slide">
            <figure>
              <img src="./images/news/c01/01.png" alt="mainNews1">
              <figcaption>
                <strong>보도자료</strong>
                <h3>국내 건설사 최초
                  대우건설, 일본 JCR에서 신용등급 획득</h3>
                <p>2024.04.12</p>
              </figcaption>
            </figure>
          </div>

          <div class="swiper-slide">
            <figure>
              <img src="./images/news/c01/02.jpg" alt="mainNews2">
              <figcaption>
                <strong>보도자료</strong>
                <h3>대우건설, 「평택 푸르지오 센터파인」 선착순 계약 일정 돌입</h3>
                <p>2024.04.28</p>
              </figcaption>
            </figure>
          </div>

          <div class="swiper-slide">
            <figure>
              <img src="./images/news/c01/03.png" alt="mainNews3">
              <figcaption>
                <strong>보도자료</strong>
                <h3>세계 3대 디자인 어워드 그랜드 슬램 달성 대우건설 , 독일 레드닷 디자인 어워드 3개 작품 본상 수상</h3>
                <p>2024.04.05</p>
              </figcaption>
            </figure>
          </div>

        </div><!--//swiper-wrapper-->


        <!-- Add Arrows -->
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>

      </div> <!--//swiper-container-->

    </div> <!--//inner-->
  </section> <!--//News01-->

  <script>
    var swiper = new Swiper('.swiper-container', {
      spaceBetween: 30,
      effect: 'fade',
      fadeEffect: {
        crossFade: true
      },
      autoplay: {
        delay: 3500,
        disableOnInteraction: false,
      },
      loop: true,
      speed: 900,

      navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
      },
    });
  </script>


  <!-- ----------News02----------- -->
  <section id="News02" >
    <div class="inner">
      <h2>보도자료</h2>

      <!-- 검색 -->
      <div id="search">
        <label for="search-input">
          <img src="./images/news/c02/search_ICON.png" alt="돋보기">
        </label>

        <input type="text" id="search-input" placeholder="검색어를 입력해주세요">
      
        <button type="submit" id="search-button" class="pc"> search</button>

        <button type="submit" id="search-button" class="m_s"> <img src="./images/news/c02/search_ICON.png" alt="돋보기">

        </button>
      </div>

      <div class="container2">

        <div class="more">
          <figure>
            <img src="./images/news/c02/01.jpg" alt="기사사진">
            <figcaption>
              <h4>대우건설, 「푸르지오 스타셀라49」 6월 분양대우건설, 「푸르지오 스타셀라49」 6월 분양</h4>
              <p class="date">2024.05.20</p>
            </figcaption>
          </figure>

          <figure>
            <img src="./images/news/c02/02.png" alt="기사사진">
            <figcaption>
              <h4>대우건설, 아프리카 인프라 시장 공략 강화</h4>
              <p class="date">2024.05.16</p>
            </figcaption>
          </figure>

          <figure>
            <img src="./images/news/c02/03.png" alt="기사사진">
            <figcaption>
              <h4> 대우건설, 「평택 푸르지오 센터파인」 3월 7일 특별공급 청약 시작</h4>
              <p class="date">2024.05.04</p>
            </figcaption>
          </figure>
        </div> <!--//more-->

        <div class="more">
          <figure>
            <img src="./images/news/c02/04.png" alt="기사사진">
            <figcaption>
              <h4> 대우건설, 아프리카 대륙 정상급 지도자 연쇄 면담 진행</h4>
              <p class="date">2024.05.03</p>
            </figcaption>
          </figure>

          <figure>
            <img src="./images/news/c02/05.png" alt="기사사진">
            <figcaption>
              <h4>대우건설, 해외시장 진출 가속화</h4>
              <p class="date">2024.04.29</p>
            </figcaption>
          </figure>

          <figure>
            <img src="./images/news/c02/08.jpg" alt="기사사진">
            <figcaption>
              <h4>대우건설, 글로벌 건설 디벨로퍼 전환 가속화</h4>
              <p class="date">2024.04.28</p>
            </figcaption>
          </figure>
        </div> <!--//more-->

        <div class="more">
          <figure>
            <img src="./images/news/c02/09.png" alt="기사사진">
            <figcaption>
              <h4>대우건설, 산성구역 재개발 통해 ‘산성역 헤리스톤’ 6월 분양</h4>
              <p class="date">2024.04.16</p>
            </figcaption>
          </figure>

          <figure>
            <img src="./images/news/c02/10.png" alt="기사사진">
            <figcaption>
              <h4>대우건설, 인도네시아 인프라 프로젝트 참여</h4>
              <p class="date">2024.04.02</p>
            </figcaption>
          </figure>

          <figure>
            <img src="./images/news/c02/11.jpg" alt="기사사진">
            <figcaption>
              <h4>대우건설, 「푸르지오 스타셀라49」 6월 분양</h4>
              <p class="date">2024.03.30</p>
            </figcaption>
          </figure>
        </div> <!--//more-->

        <div class="more">
          <figure>
            <img src="./images/news/c02/15.png" alt="기사사진">
            <figcaption>
              <h4>하이엔드 아파트의 정수 담은 부산 69층 랜드마크 주거단지 대우건설, 『블랑 써밋 74』 6월 분양 </h4>
              <p class="date">2024.03.24</p>
            </figcaption>
          </figure>

          <figure>
            <img src="./images/news/c02/13.png" alt="기사사진">
            <figcaption>
              <h4>대우건설, 캄보디아 천연가스발전소 주기기 계약 체결</h4>
              <p class="date">2024.03.19</p>
            </figcaption>
          </figure>

          <figure>
            <img src="./images/news/c02/14.jpg" alt="기사사진">
            <figcaption>
              <h4>대우건설, 동부간선도로 지하화사업 본격 착수 실시계획 승인 완료</h4>
              <p class="date">2024.03.11</p>
            </figcaption>
          </figure>
        </div> <!--//more-->

        <div class="more">
          <figure>
            <img src="./images/news/c02/01.jpg" alt="기사사진">
            <figcaption>
              <h4>대우건설, 「푸르지오 스타셀라49」 6월 분양대우건설, 「푸르지오 스타셀라49」 6월 분양</h4>
              <p class="date">2024.05.20</p>
            </figcaption>
          </figure>

          <figure>
            <img src="./images/news/c02/02.png" alt="기사사진">
            <figcaption>
              <h4>대우건설, 아프리카 인프라 시장 공략 강화</h4>
              <p class="date">2024.05.16</p>
            </figcaption>
          </figure>

          <figure>
            <img src="./images/news/c02/03.png" alt="기사사진">
            <figcaption>
              <h4> 대우건설, 「평택 푸르지오 센터파인」 3월 7일 특별공급 청약 시작</h4>
              <p class="date">2024.05.04</p>
            </figcaption>
          </figure>
        </div> <!--//more-->

        <div class="more">
          <figure>
            <img src="./images/news/c02/04.png" alt="기사사진">
            <figcaption>
              <h4> 대우건설, 아프리카 대륙 정상급 지도자 연쇄 면담 진행</h4>
              <p class="date">2024.05.03</p>
            </figcaption>
          </figure>

          <figure>
            <img src="./images/news/c02/05.png" alt="기사사진">
            <figcaption>
              <h4>대우건설, 해외시장 진출 가속화</h4>
              <p class="date">2024.04.29</p>
            </figcaption>
          </figure>

          <figure>
            <img src="./images/news/c02/08.jpg" alt="기사사진">
            <figcaption>
              <h4>대우건설, 글로벌 건설 디벨로퍼 전환 가속화</h4>
              <p class="date">2024.04.28</p>
            </figcaption>
          </figure>
        </div> <!--//more-->

        <div class="more">
          <figure>
            <img src="./images/news/c02/09.png" alt="기사사진">
            <figcaption>
              <h4>대우건설, 산성구역 재개발 통해 ‘산성역 헤리스톤’ 6월 분양</h4>
              <p class="date">2024.04.16</p>
            </figcaption>
          </figure>

          <figure>
            <img src="./images/news/c02/10.png" alt="기사사진">
            <figcaption>
              <h4>대우건설, 인도네시아 인프라 프로젝트 참여</h4>
              <p class="date">2024.04.02</p>
            </figcaption>
          </figure>

          <figure>
            <img src="./images/news/c02/11.jpg" alt="기사사진">
            <figcaption>
              <h4>대우건설, 「푸르지오 스타셀라49」 6월 분양</h4>
              <p class="date">2024.03.30</p>
            </figcaption>
          </figure>
        </div> <!--//more-->

        <div class="more">
          <figure>
            <img src="./images/news/c02/15.png" alt="기사사진">
            <figcaption>
              <h4>하이엔드 아파트의 정수 담은 부산 69층 랜드마크 주거단지 대우건설, 『블랑 써밋 74』 6월 분양 </h4>
              <p class="date">2024.03.24</p>
            </figcaption>
          </figure>

          <figure>
            <img src="./images/news/c02/13.png" alt="기사사진">
            <figcaption>
              <h4>대우건설, 공주 천연가스발전소 주기기 구매 계약 체결</h4>
              <p class="date">2024.03.19</p>
            </figcaption>
          </figure>

          <figure>
            <img src="./images/news/c02/14.jpg" alt="기사사진">
            <figcaption>
              <h4>대우건설, 동부간선도로 지하화사업 본격 착수 실시계획 승인 완료</h4>
              <p class="date">2024.03.11</p>
            </figcaption>
          </figure>
        </div> <!--//more-->


        <a href="#" id="loadMore">더보기</a>

      </div> <!--//contaniner2-->



    </div> <!--//inner-->
  </section><!--//News02-->


  
  <div class="top">
    <!--top버튼-->
    <a id="topBtn" href="#"><img src="./images/common/top-w.png"></a>
    <a id="topBtnm" href="#"><img src="./images/common/top-wM.png" /></a>
  </div> <!--//top-->
  

  
<?php
  include "./footer.php";
?>