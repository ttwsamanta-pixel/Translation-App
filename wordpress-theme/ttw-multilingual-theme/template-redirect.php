<?php

/**

 *Template Name: Redirect APP Page

 */


?>
<body onload="redirectByMobileOS()">

<script>
function redirectByMobileOS() {
  var userAgent = navigator.userAgent || navigator.vendor || window.opera;

//for Android
    if (/android/i.test(userAgent)) {
        window.location.href = "https://play.google.com/store/apps/details?id=com.travelandtourworld.android.app";
    }

//For iPhone / iPad / iPod  (iOS
    if (/iPad|iPhone|iPod/.test(userAgent) && !window.MSStream) {
        window.location.href = "https://apps.apple.com/in/app/travel-and-tour-world/id885403552";
    }
}
</script>
</body>