<script type="text/javascript">
<!--
   if (navigator.userAgent.indexOf('iPhone') != -1) {//iPhone用 stylesheet
      document.write('<link rel="stylesheet" href="inc/mobile_style.css" type="text/css" media="only screen and (max-device-width:480px) and (-webkit-device-pixel-ratio:1)">');
      document.write('<link rel="stylesheet" href="inc/mobile_style.css" type="text/css" media="only screen and (max-device-width:480px) and (-webkit-device-pixel-ratio:2)">');
   } else if (navigator.userAgent.indexOf('Android') != -1) {//Android用 stylesheet
      document.write('<link rel="stylesheet" href="inc/mobile_style.css" type="text/css">');
   } else {//iPhone & Android以外のアクセス向け stylesheet
      document.write('<link rel="stylesheet" href="inc/style.css" media="all">');
   }
-->
</script>


<script type="text/javascript">

  var _gaq = _gaq || [];
  _gaq.push(['_setAccount', 'UA-39738984-3']);
  _gaq.push(['_trackPageview']);

  (function() {
    var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
    ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
    var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
  })();

</script>


<script type="text/javascript">
$(function(){
    $('.subMenu').hide();
	$('.contentsfoot_onlsp .archive').click(function(e){     
		$('+ul.subMenu',this).slideToggle();
	});
});
</script>
