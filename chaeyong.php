<?php
  include "./header_02.php";
?>


  <script type="text/javascript">
    jQuery(document).ready(function () {
      jQuery("#jquery-accordion-menu").jqueryAccordionMenu();

    });

    $(function () {
      //顶部导航切换 위쪽 탐색 전환
      $("#demo-list li").click(function () {

        $("#demo-list li.active").removeClass("active")
        $(this).addClass("active");
      })
    })	
  </script>

  <section id="Chaeyong_01">

    <h2>채용공고</h2>


    <!-- 검색 -->
    <div id="C_search">
      <form id="Chaeyong-form">
        <input type="text" id="Chaeyong-input" placeholder="찾으시는 공고를 검색해보세요" size="25">

        <button type="submit" id="Chaeyong-button" class="pc"> <img src="./images/chaeyong/search.png" alt=""></button>
      </form>
      <p class="tag">
        <a href="javascript:;">#지역</a>
        <a href="javascript:;">#직무</a>
        <a href="javascript:;">#상품</a>
        <a href="javascript:;">#인사</a>
        <a href="javascript:;">#회계</a>
      </p>

    </div>


    <ul class="pc_icon">
      <li> <img src="./images/chaeyong/job_ico_01.png" alt="icon">인사</li>
      <li> <img src="./images/chaeyong/job_ico_02.png" alt="icon">건축</li>
      <li> <img src="./images/chaeyong/job_ico_03.png" alt="icon">플랜트기계</li>
      <li> <img src="./images/chaeyong/job_ico_04.png" alt="icon">플랜트전기</li>
      <li> <img src="./images/chaeyong/job_ico_05.png" alt="icon">조경</li>
      <li> <img src="./images/chaeyong/job_ico_06.png" alt="icon">정비</li>
    </ul>





  </section>


  <section id="Chaeyong_02">
    <h2>접수중인 공고</h2>

    <div class="jeobsu">
      <p class="ing">접수중</p>
      <h4>2024년 장애인/보훈대상자 상시 채용</h4>
      <p class="date">2024.01.01 ~ 2024.12.31</p>
      <p class="jiwon"><a href="javascript:;">지원하기</a></p>
    </div>

    <div class="jeobsu">
      <p class="ing">접수중</p>
      <h4>2024년 상반기 건축/주택 경력직 PJT 채용 (전분야)</h4>
      <p class="date">2024.01.17 ~ 2024.06.30</p>
      <p class="jiwon"><a href="javascript:;">지원하기</a></p>
    </div>


  </section>

  <section id="Chaeyong_03">
    <div class="inner">


      <h2> FAQ <br> <span>채용과 관련된 문의사항에 대한 답변을 제공해 드립니다.</span></h2>

      <!-- 아코디언 -->
      <div id="jquery-accordion-menu" class="jquery-accordion-menu red">

        <ul id="demo-list">

          <li><a href="javascript:;"><img src="./images/chaeyong/Q.png" alt="Q">전형절차에 대해 알려주세요</a>
            <ul class="submenu">
              <li><a href="javascript:;">경력공채의 경우 서류전형 → 인적성/면접(실무, 영어) → 채용검진/처우협의로 진행됩니다. <br>
                  고용형태별 전형절차는 아래와 같습니다.<br>
                  정직 : 서류전형 → 인적성검사 → 면접(실무/임원) → 채용검진 → 처우협의 → 최종합격<br>
                  계약직 : 서류전형 → 인성검사 → 면접(실무/현장) → 채용검진 → 처우협의 → 최종합격<br>
                  전문직(국내) : 서류전형 → 인성검사 → 현장면접 → 채용검진 → 처우협의 → 최종합격<br>
                  전문직(해외) : 서류전형 → 인성검사 → 어학구술테스트* → 현장면접 → 채용검진 → 처우협의 → 최종합격</a></li>
            </ul>
          </li>
          <li><a href="javascript:;"><img src="./images/chaeyong/Q.png" alt="Q">모집분야에 대해 상세히 알려주세요</a>
            <ul class="submenu">
              <li><a href="javascript:;">고용형태별 모집분야는 아래와 같습니다.<br>
                  정직/계약직 : 건축, 토목, 기계, 전기, 사무, 중기(해외)<br>
                  전문직 : 건축, 토목, 기계, 전기, 안전, 품질, 보건, 사무, 중기(해외)<br>
                  채용직 : 서무, CAD, 마케팅, 일반노무, 십장, 안전반장, 공무지원, 품질지원<br>
                  기능직 : 건축십장(건축), 토목십장(토목), 철골(기계), 기계설치공(기계), 플랜트배관/비계/용접공(플랜트), 전기십장(전기), 하체/유압/정비반장(중기) 등</a></li>
            </ul>
          </li>
          <li><a href="javascript:;"><img src="./images/chaeyong/Q.png" alt="Q">채용 시 고용형태는 어떻게 결정되나요?</a>
            <ul class="submenu">
              <li><a href="javascript:;">채용공고별로 고용형태가 다르므로 공고 내용을 확인하시기 바랍니다.<br>
                  내부검토에 따라 지원하신 고용형태와 다른 고용형태로 채용 제안이 될 수 있습니다. 이 경우 별도로 안내드립니다.</a></li>
            </ul>
          </li>

          <li><a href="javascript:;"><img src="./images/chaeyong/Q.png" alt="Q">타 회사 재직 중인 경우 퇴직 의사는 언제 밝혀야 하나요? </a>
            <ul class="submenu">
              <li><a href="javascript:;">채용은 개인별 입사가능시점을 고려하여 결정되고 있습니다.<br>
                  채용담당자로부터 채용확정사실 및 채용예정일을 확인한 후에 퇴직절차를 진행하시기 바랍니다.</a></li>
            </ul>
          </li>

          <li><a href="javascript:;"> <img src="./images/chaeyong/Q.png" alt="Q">인적성검사는 어떻게 진행되나요?</a>
            <ul class="submenu">
              <li><a href="javascript:;">정직 지원자는 인적성검사, 계약직/전문직 지원자는 인성검사 대상입니다.<br>
                  검사는 온라인으로 실시하며, 상세 일정 및 진행방법은 대상자에게 별도로 안내드립니다.</a></li>
            </ul>
          </li>

        </ul><!--//아코디언리스트 끝-->
      </div> <!--//아코디언-->




    </div> <!--//inner-->

    


    <div class="happy">
      <p> FAQ에 원하는 답변이 없으신가요? </p>
      <button type="submit" id="Q">채용문의</button>
    </div>


  </section>


	<?php
  include("./footer.php")
  ?>