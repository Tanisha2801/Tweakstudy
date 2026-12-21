</div>
</div>
<script>
/* Missing uploaded images: comment avatars get a default picture, other broken images are hidden. */
(function(){
  var AV="images/user.svg";
  function fix(i){
    if(i.dataset.fixed){return;} i.dataset.fixed="1";
    if(i.parentNode && i.parentNode.tagName==="A" && i.parentNode.getAttribute("href")==="" && i.getAttribute("alt")===""){ i.src=AV; } else { i.style.display="none"; }
  }
  document.addEventListener("error",function(e){ if(e.target && e.target.tagName==="IMG"){ fix(e.target); } },true);
  window.addEventListener("load",function(){ document.querySelectorAll("img").forEach(function(i){ if(i.complete && i.naturalWidth===0 && i.src){ fix(i); } }); });
})();
</script>
</body>
          
<style>
.top-footer.landing-footer {
    padding: 1.25em 0 !important;
}
</style>		
			  <footer role="contentinfo" class="top-footer landing-footer">
                <div class="container page-section text-center">
                    <!-- SOCIAL ICONS -->
                    <div class="dima-social circle-social social-media social-big">
                        <ul class="inline whait-border clearfix" style="width: 20%;margin-right: 40%;margin-left: 40%;">
                        <li class="facebook"> <a   href="https://www.facebook.com/tweakstudy/?fref=ts" target="_blank"><i class="fa fa-facebook"></i></a>
                                        </li>
                             <li class="android"><a  target="_blank" href="https://play.google.com/store/apps/details?id=com.pragma.tweakstudy1&hl=en"><i class="fa fa-android"></i></a> </li>
                              <li class="apple"> <a  target="_blank" href="https://itunes.apple.com/us/app/tweak-study/id1129109686?ls=1&mt=8"><i class="fa fa-apple"></i></a> </li>
                            
                           
                        </ul>
                    </div>
                    <!--! SOCIAL ICONS -->
                    <div class="double-clear"></div>
                    <!-- COPYRIGHT -->
                    <div class="copyright undertitle ">
                        <p class="undertitle ">© <?php echo date('Y')?> Tweak Study. Created by
                        <a  href="https://www.pragmainfotech.com" target="_blank">Pragma Infotech</a>
                        </p>
                    </div>
                    <!--! COPYRIGHT -->
                </div>
            </footer>
          
            
            
             <!-- 1)Important in all pages -->

            <!--
            <script src="http://ajax.googleapis.com/ajax/module/jquery/2.1.3/jquery.min.js"></script>
            <script>window.jQuery || document.write('<script src="js/module/jquery-2.1.1.min.js"><\/script>')</script>
            -->
            <script src="js/core/load.js"></script>
            <script src="js/core/jquery.easing.1.3.js"></script>
            <script src="js/core/modernizr-2.8.2.min.js"></script>
            <script src="js/core/imagesloaded.pkgd.min.js"></script>
           <script src="js/core/respond.src.js"></script>
          <script src="js/libs.min.js"></script>

          <script src="js/specific/mediaelement/mediaelement-and-player.min.js"></script>
            <script src="js/specific/video.js"></script>
            <script src="js/specific/bigvideo.js"></script>
           <!-- <script src="js/maps.js"></script>-->
            <!--<script src="js/specific/gmap3.min.js"></script>-->
            <!--<script src="js/map.js"></script>-->
            <script type="text/javascript" src="js/specific/revolution-slider/js/jquery.themepunch.tools.min.js"></script>
            <script type="text/javascript" src="js/specific/revolution-slider/js/jquery.themepunch.revolution.min.js"></script>
            <script src="js/main.js"></script>
            <!--! FOOTER -->