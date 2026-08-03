$(function() {
	var topBtn = $('.pageup');
    topBtn.click(function () {
		$('body,html').animate({
			scrollTop: 0
		}, 1000);
		return false;
    });
});
