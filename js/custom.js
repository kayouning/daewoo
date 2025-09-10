/*
   Load more content with jQuery -Web Taxonomy

*/


$(function () {
    $(".container2 .more").slice(0, 2).show();
                                       //↑처음에 보여지는 개수

    //↓더보기 눌렀을때
    //evert 객체는 사용자 정의명 : 흔히 e or event or 그외 다른이름들 사용
    $(".container2 #loadMore").on('click', function (event) {

        var height = $(document).height() - $(window).height();
        //↑이벤트 객체.메소드();
        //preventDefault(); --> a 요소 내의 href속성값을 못 읽어들이게함
        //결론 : 스크립트의  click 사건만을 처리하고 함수 종료

        event.preventDefault();

        $(".container2 .more:hidden").slice(0, 1).show();
        window.scrollTo(0, height);
        if ($(".container2 .more:hidden").length == 0) {
             $("#loadMore").hide();
        }
        /*$('html,body').animate({
             scrollTop: $(this).offset().top
         }, 0);*/
    });
});


