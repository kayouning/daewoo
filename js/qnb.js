// pc형
	$(document).ready(function(){
		$('.cate_layer1').hide();
		$('.cate_btn1').toggle (
			function(){
				$('.cate_layer1').slideDown("400");
				$(".cate_btn1 a").addClass("on");
			},
			function(){
				$('.cate_layer1').slideUp("400");
				$(".cate_btn1 a").removeClass("on");
			}
		);
	});
	// tablet형
	$(document).ready(function(){
		$('.menu.btn2').hide();
		$('.cate_btn2').toggle (
			function(){
				$('.menu.btn2').slideDown("400");
				$(".cate_btn2 a").addClass("on");
			},
			function(){
				$('.menu.btn2').slideUp("400");
				$(".cate_btn2 a").removeClass("on");
			}
		);
	});

	// moblie형
	$(document).ready(function(){
		$('.menu.btn3').hide();
		$('.cate_btn3').toggle (
			function(){
				$('.menu.btn3').slideDown("400");
				$(".cate_btn3 a").addClass("on");
			},
			function(){
				$('.menu.btn3').slideUp("400");
				$(".cate_btn3 a").removeClass("on");
			}
		);
	});

	//---------------------------서브----------------------------

	//pc
	$(document).ready(function(){
		$('.cate_layer4').hide();
		$('.cate_btn4').toggle (
			function(){
				$('.cate_layer4').slideDown("400");
				$(".cate_btn4 a").addClass("on");
			},
			function(){
				$('.cate_layer4').slideUp("400");
				$(".cate_btn4 a").removeClass("on");
			}
		);
	});
	//tablet
	$(document).ready(function(){
		$('.menu.btn5').hide();
		$('.cate_btn5').toggle (
			function(){
				$('.menu.btn5').slideDown("400");
				$(".cate_btn5 a").addClass("on");
			},
			function(){
				$('.menu.btn5').slideUp("400");
				$(".cate_btn5 a").removeClass("on");
			}
		);
	});
	//mobile
	$(document).ready(function(){
		$('.menu.btn6').hide();
		$('.cate_btn6').toggle (
			function(){
				$('.menu.btn6').slideDown("400");
				$(".cate_btn6 a").addClass("on");
			},
			function(){
				$('.menu.btn6').slideUp("400");
				$(".cate_btn6 a").removeClass("on");
			}
		);
	});
