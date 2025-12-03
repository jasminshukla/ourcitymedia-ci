<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>push notification</title>
</head>
<body>
<h2>Firebase Web Push Notification</h2>

<p id="token"></p>

<script src="https://www.gstatic.com/firebasejs/7.14.6/firebase-app.js"></script>
<script src="https://www.gstatic.com/firebasejs/7.14.6/firebase-messaging.js"></script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
    const firebaseConfig = {
        apiKey: "AIzaSyC-lHSsT2BVUAOXj5LRMcN0qI2YlzmNLpA",
        authDomain: "our-city-94c68.firebaseapp.com",
        projectId: "our-city-94c68",
        storageBucket: "our-city-94c68.appspot.com",
        messagingSenderId: "1049665186195",
        appId: "1:1049665186195:web:119d1d595a3a8450712066",
        measurementId: "G-1QLWZ8L7NM"
    };
    firebase.initializeApp(firebaseConfig);
    const messaging=firebase.messaging();

    function IntitalizeFireBaseMessaging() {
        messaging
            .requestPermission()
            .then(function () {
                console.log("Notification Permission");
                return messaging.getToken();
            })
            .then(function (token) {
                
            //     $.ajax({
            //       url: "<?= base_url('api/common/pushNotification'); ?>",
            //       method: "POST",
            //       data: {
            //           'token':token,
            //           'title':'<?= $title; ?>',
            //           'message':'<?= $message; ?>',
            //       },
            //       dataType: 'json',
            //       success:function(res){
            //         //   alert(res);
            //       }
            //   });
                // console.log("Token : "+token);
                document.getElementById("token").innerHTML=token;
            })
            .catch(function (reason) {
                alert(reason);
            });
    }

    messaging.onMessage(function (payload) {
        console.log(payload);
        const notificationOption={
            body:payload.notification.body,
            icon:payload.notification.icon
        };

        if(Notification.permission==="granted"){
            var notification=new Notification(payload.notification.title,notificationOption);

            notification.onclick=function (ev) {
                ev.preventDefault();
                window.open(payload.notification.click_action,'_blank');
                notification.close();
            }
        }

    });
    messaging.onTokenRefresh(function () {
        messaging.getToken()
            .then(function (newtoken) {
                alert("New Token : "+ newtoken);
            })
            .catch(function (reason) {
                // console.log(reason);
				alert(reason);
            })
    })
    IntitalizeFireBaseMessaging();
</script>
</body>
</html>