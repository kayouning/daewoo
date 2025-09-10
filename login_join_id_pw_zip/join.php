<?php
  include ("./header.php");
?>


  <script src="https://t1.daumcdn.net/mapjsapi/bundle/postcode/prod/postcode.v2.js"></script>
  <link rel="stylesheet" href="../css/login.css">


<div id="J_visual"></div>
  <section id="join">
    <div class="inner">

      <form id="registerForm" action="register.php" method="POST">
      <h2 class="join_title">회원가입</h2>
        <p class="join_subtitle">대우건설 회원가입을 하시면 다양한 정보 및 서비스를 이용하실 수 있습니다.</p>
        <p class="join_info">필수입력정보</p>

        <div class="form-group1">
          <div class="group1_gray"><label for="Joinuser" class="joinuser">아이디</label></div>
          <input type="text" id="Joinuser" name="username"  required>
        </div>

        <div class="form-group2">
          <div class="group2_gray"><label for="Joinpw" class="joinpw">비밀번호</label></div>
          <input type="password" id="Joinpw" name="password"  required>
        </div>

        <div class="form-group3">
          <div class="group3_gray"><label for="Joinpw2" class="joinpw2">비밀번호 확인</label></div>
          <input type="password" id="Joinpw2" name="confirm_password" required>
        </div>

        <div class="form-group4">
          <div class="group4_gray"><label for="Joinname" class="joinname">이름</label></div>
          <input type="text" id="Joinname" name="name"  required>
        </div>

        <div class="form-group5">
          <div class="group5_gray"><label for="Address" class="address">주소</label></div>
          <div class="Address_group">
            <input type="text" id="Address" name="postal_code" placeholder="우편번호" required>
            <button class="address_button" type="button" onclick="execDaumPostcode()"></button><br>
            <input type="text" id="Address2" name="address" placeholder="기본주소" required><br>
            <input type="text" id="Address3" name="address_detail" placeholder="나머지 주소(선택 입력가능)">
          </div>
        </div>


        <div class="form-group6">
          <div class="group6_gray"><label for="Tell" class="tell">일반전화</label></div>
          <div class="Tell_group">
            <select id="tell-prefix" name="tell_prefix">
              <option value="02">02</option>
              <option value="010">010</option>
              <option value="070">070</option>
              <option value="031">031</option>
              <option value="032">032</option>
              <option value="051">051</option>
            </select>
            <label class="tell2">-</label>
            <input type="text" id="Tell1" name="tell1" required>
            <label class="tell2">-</label>
            <input type="text" id="Tell2" name="tell2" required>
          </div>
        </div>


        <div class="form-group7">
          <div class="group7_gray"><label for="Phone" class="phone">휴대전화</label></div>
          <div class="Phone_group">
            <select id="phone-prefix" name="phone_prefix">
              <option value="010">010</option>
              <option value="011">011</option>
              <option value="016">016</option>
              <option value="017">017</option>
              <option value="018">018</option>
              <option value="019">019</option>
            </select>
            <label class="phone2">-</label>
            <input type="text" id="Phone1" name="phone1" required>
            <label class="phone2">-</label>
            <input type="text" id="Phone2" name="phone2" required>
          </div>
        </div>


        <div class="form-group8">
          <div class="group8_gray"><label for="Email" class="email">이메일</label></div>
          <input type="email" id="Email" name="email"  required>
        </div>
        
        <div id="join_box">
        <button class="join_button2" type="submit">가입하기</button>
        <button class="join_button" type="button" onclick = "location.href = './login.php' ">취소</button>
        </div>



      </form>
      
    </div>
    </div>

  </section>

  <script>
    function execDaumPostcode() {
      new daum.Postcode({
        oncomplete: function(data) {
          var addr = ''; // 주소 변수
          var extraAddr = ''; // 참고항목 변수

          // 사용자가 선택한 주소 타입에 따라 해당 주소 값을 가져온다.
          if (data.userSelectedType === 'R') { // 사용자가 도로명 주소를 선택했을 경우
            addr = data.roadAddress;
          } else { // 사용자가 지번 주소를 선택했을 경우
            addr = data.jibunAddress;
          }

          // 사용자가 선택한 주소가 도로명 타입일때 참고항목을 조합한다.
          if (data.userSelectedType === 'R') {
            // 법정동명이 있을 경우 추가한다. (법정리는 제외)
            // 법정동의 경우 마지막 문자가 "동/로/가"로 끝난다.
            if (data.bname !== '' && /[동|로|가]$/g.test(data.bname)) {
              extraAddr += data.bname;
            }
            // 건물명이 있고, 공동주택일 경우 추가한다.
            if (data.buildingName !== '' && data.apartment === 'Y') {
              extraAddr += (extraAddr !== '' ? ', ' + data.buildingName : data.buildingName);
            }
            // 표시할 참고항목이 있을 경우, 괄호까지 추가한 최종 문자열을 만든다.
            if (extraAddr !== '') {
              extraAddr = ' (' + extraAddr + ')';
            }
            // 조합된 참고항목을 해당 필드에 넣는다.
            document.getElementById("Address2").value = addr + extraAddr;

          } else {
            document.getElementById("Address2").value = addr;
          }

          // 우편번호와 주소 정보를 해당 필드에 넣는다.
          document.getElementById('Address').value = data.zonecode;
          document.getElementById("Address2").value = addr;
          // 커서를 상세주소 필드로 이동한다.
          document.getElementById("Address3").focus();
        }
      }).open();
    }
  </script>


<?php
  include ("./footer.php");
?>