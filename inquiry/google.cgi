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


<script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');

  ga('create', 'UA-106318685-1', 'auto');
  ga('send', 'pageview');

</script>


<script type="text/javascript">
$(function(){
    $('.subMenu').hide();
	$('.contentsfoot_onlsp .archive').click(function(e){
		$('+ul.subMenu',this).slideToggle();
	});
});
</script>
