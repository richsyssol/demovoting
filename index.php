<?php include'includes/session.php';?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml"><head>
<meta http-equiv="content-type" content="text/html; charset=UTF-8">
    <title>डेमो मतदान यंत्र</title>
     <link rel="shortcut icon" type="image/x-icon" href="%E0%A4%A1%E0%A5%87%E0%A4%AE%E0%A5%8B%20%E0%A4%AE%E0%A4%A4%E0%A4%A6%E0%A4%BE%E0%A4%A8%20%E0%A4%AF%E0%A4%82%E0%A4%A4%E0%A5%8D%E0%A4%B0_files/ballot.jpg">
<link href="https://fonts.googleapis.com/css2?family=Akshar:wght@300..700&amp;display=swap" rel="stylesheet">
<link type="text/css" rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&amp;family=Poppins:ital,wght@0,400;0,500;0,600;0,800;1,400;1,500;1,600;1,800&amp;display=swap">
 <script src="http://code.jquery.com/jquery-1.9.1.js"></script>
 <script>
      $(function () {
        $('form').bind('submit', function () {
          $.ajax({
            type: 'post',
            url: 'form_submit.php',
            data: $('form').serialize(),
            success: function () {
            //  alert('form was submitted');
            }
          });
          return false;
        });
      });
    </script>
<!-- css link -->
<link rel="stylesheet" href="css/style.css">
</head>
<body style="width:100%">

<div class="popup" id="popup">
  <span class="close-btn btn btn-danger" onclick="closePopup()">close</span>
  <div>
    <h1> नाशिक लोकसभा मतदार संघ सार्वत्रिक निवडणूक 2024</h1>
    <h2>मतदान कसे करावे हे समजून घेण्यासाठी खालील बटन दाबा.</h2>
    <h1 class="head">आपल्या मित्र परिवाराला पाठविण्यासाठी खालील बटनावर क्लीक करा.<a href="https://api.whatsapp.com/send?text= मी डेमो मतदान केले,तुम्ही केले का?? : https://karangaykar.demovoting.com/" target="_blank"><img id="wimage" src="image/wp.png"></a></span>
    </h1>
  </div>
</div>


<audio id="audio1" src="audio/sound.mp3"></audio>
<audio id="audio2" src="audio/final-wrong-press-beep.mp3"></audio>
    
<div class="aspNetHidden">
</div>
    <div style="text-align:center;font-family: Akshar, sans-serif; font-size:4vw; margin-top:30px">
      नाशिक लोकसभा मतदार संघ सार्वत्रिक निवडणूक 2024 <br>
डमी मतदान यंत्र


    </div>
    <div style="width:100%;">
    <div class="buttonIntro" style="width:80% !important; text-align:center; margin:0 auto; margin-bottom:20px;font-family: Akshar, sans-serif; font-size:3vw">
        
        
        डेमो मतदानासाठी सिलेंडर या निशाणी समोरील निळे बटन दाबावे.</div>
        </div>
        <div style="width:100%;margin-top: 40px;">
            <div style="width:90% !important; text-align:center; margin:0 auto; margin-bottom:20px;font-family: Akshar, sans-serif; font-size:4vw">
            <span style="background-color:#ff6634;padding: 10px; color: #ffffff;font-weight: bold;font-size:4vw;display: inline-block;width: 60%;border-radius: 10px;">मतदानाच्या दिवशी सुद्धा सिलेंडर या निशाणी समोरील निळे बटन दाबावे.</span>  
                <a href="https://api.whatsapp.com/send?text= मी डेमो मतदान केले,तुम्ही केले का?? : https://karangaykar.demovoting.com/" target="_blank"><img id="wimage" src="image/wp.png"></a>                <img id="simage">

                
                </div>
            </div>
    <table style="margin:0 auto; width:98%; text-align:center; border-collapse: collapse; font-family: Akshar, sans-serif; font-size:4vw">
        <tbody><tr>
            <td style="border:2px solid #000000; padding:10px; ">
                S.No.
            </td>
            <td style="border:2px solid #000000; padding:10px">
                Name of Candidate
            </td>
            <td style="border:2px solid #000000; padding:10px; ">
                Photo
            </td>

            <td style="border:2px solid #000000; padding:10px">
                Election <br> Symbol
            </td>
            <td style="border:2px solid #000000; padding:10px">
                Bulb
            </td>
            <td style="border:2px solid #000000; padding:10px; ">
                Button
            </td>
        </tr>
        <tr>
            <td style="border:2px solid #000000; ">
                1.
            </td>
            <td style="border:2px solid #000000; ">
            </td>
            <td style="border:2px solid #000000; ">
                 
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
                <!--<span style='font-size:8vw;'>&#8678;</span>-->
                <img id="errorimage1" src="image/bulb.png" style="width:6vw">
            </td>
            <td style="border:2px solid #000000; margin-top:10px; margin-bottom:10px  ">
                <div id="errorbtn1" class="button" style="width:100% !important" onclick="playAudio('audio2','errorimage1')"></div>
            </td>
        </tr>
        <tr>
            <td style="border:2px solid #000000; ">
                2.
            </td>
            <td style="border:2px solid #000000; ">
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
                <!--<span style='font-size:8vw;'>&#8678;</span>-->
                <img id="errorimage2" src="image/bulb.png" style="width:6vw">
            </td>
            <td style="border:2px solid #000000;  ">
                <div id="errorbtn2" class="button" style="width:100% !important" onclick="playAudio('audio2','errorimage2')"></div>
            </td>
        </tr>

        <tr>
            <td style="border:2px solid #000000; ">
                3.
            </td>
            <td style="border:2px solid #000000; ">
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
                <!--<span style='font-size:8vw;'>&#8678;</span>-->
                <img id="errorimage3" src="image/bulb.png" style="width:6vw">
            </td>
            <td style="border:2px solid #000000;  ">
                <div id="errorbtn3" class="button" style="width:100% !important" onclick="playAudio('audio2','errorimage3')"></div>
            </td>
        </tr>
        
        <tr>
            <td style="border:2px solid #000000; ">
                4.
            </td>
            <td style="border:2px solid #000000; ">
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
                <!--<span style='font-size:8vw;'>&#8678;</span>-->
                <img id="errorimage5" src="image/bulb.png" style="width:6vw">
            </td>
            <td style="border:2px solid #000000;  ">
                <div id="errorbtn5" class="button" style="width:100% !important" onclick="playAudio('audio2','errorimage5')"></div>
            </td>
        </tr>
        <tr>
            <td style="border:2px solid #000000; ">
                5.
            </td>
            <td style="border:2px solid #000000; ">
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
                <!--<span style='font-size:8vw;'>&#8678;</span>-->
                <img id="errorimage6" src="image/bulb.png" style="width:6vw">
            </td>
            <td style="border:2px solid #000000;  ">
                <div id="errorbtn6" class="button" style="width:100% !important" onclick="playAudio('audio2','errorimage6')"></div>
            </td>
        </tr>
        <tr style="height:10vw;">
            <td style="border:2px solid #000000; ">
                6.
            </td>
            <td style="border:2px solid #000000; color:black;font-weight:bold; ">
                करण पंढरीनाथ गायकर         
            </td>
            <td style="border:2px solid #000000; ">
                <img src="image/karangaykar.jpeg" height="145" width="145" alt="">
            </td>

            <td style="border:2px solid #000000; ">
                <img id="Img1" src="image/symbol.jpeg" style="width:10vw; height:10vw; ">
            </td>
            <td style="border:2px solid #000000; ">
                <!--<span style='font-size:8vw;'>&#8678;</span>-->
                <img id="errorimage4" src="image/bulb.png" style="width:6vw">
            </td>
            <form method="POST">
            <td style="border:2px solid #000000;">
                <input type="hidden" value="<?php echo $_SERVER['REMOTE_ADDR']; ?>" name="ip">
                <input type="hidden" name="count" value="1">
                <button type="submit"id="errorbtn4" class="buttonCorrect" style="width:100% !important" onclick="playAudio('audio1','errorimage4');">बटण दाबा</button>
            <!--    <div id="errorbtn4" name="add" class="buttonCorrect" style="width:100% !important" onclick="playAudio('audio1','errorimage4'); incrementCount();incrementCount()">बटण दाबा</div>-->
            </td>
             </form>
        </tr>

        <tr>
            <td style="border:2px solid #000000; ">
                7.
            </td>
            <td style="border:2px solid #000000; ">
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
                <!--<span style='font-size:8vw;'>&#8678;</span>-->
                <img id="errorimage7" src="image/bulb.png" style="width:6vw">
            </td>
            <td style="border:2px solid #000000;  ">
                <div id="errorbtn7" class="button" style="width:100% !important" onclick="playAudio('audio2','errorimage7')"></div>
            </td>
        </tr>
        <tr>
            <td style="border:2px solid #000000; ">
                8.
            </td>
            <td style="border:2px solid #000000; ">
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
                <!--<span style='font-size:8vw;'>&#8678;</span>-->
                <img id="errorimage8" src="image/bulb.png" style="width:6vw">
            </td>
            <td style="border:2px solid #000000;  ">
                <div id="errorbtn8" class="button" style="width:100% !important" onclick="playAudio('audio2','errorimage8')"></div>
            </td>
        </tr>
        <tr>
            <td style="border:2px solid #000000; ">
                9.
            </td>
            <td style="border:2px solid #000000; ">
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
                <!--<span style='font-size:8vw;'>&#8678;</span>-->
                <img id="errorimage9" src="image/bulb.png" style="width:6vw">
            </td>
            <td style="border:2px solid #000000;  ">
                <div id="errorbtn9" class="button" style="width:100% !important" onclick="playAudio('audio2','errorimage9')"></div>
            </td>
        </tr>
        <tr>
            <td style="border:2px solid #000000; ">
                10.
            </td>
            <td style="border:2px solid #000000; ">
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
                <!--<span style='font-size:8vw;'>&#8678;</span>-->
                <img id="errorimage10" src="image/bulb.png" style="width:6vw">
            </td>
            <td style="border:2px solid #000000;  ">
                <div id="errorbtn10" class="button" style="width:100% !important" onclick="playAudio('audio2','errorimage10')"></div>
            </td>
        </tr>
        <tr>
            <td style="border:2px solid #000000; ">
                11.
            </td>
            <td style="border:2px solid #000000; ">
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
                <!--<span style='font-size:8vw;'>&#8678;</span>-->
                <img id="errorimage11" src="image/bulb.png" style="width:6vw">
            </td>
            <td style="border:2px solid #000000;  ">
                <div id="errorbtn11" class="button" style="width:100% !important" onclick="playAudio('audio2','errorimage11')"></div>
            </td>
        </tr>
        <tr>
            <td style="border:2px solid #000000; ">
                12.
            </td>
            <td style="border:2px solid #000000; ">
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
                <!--<span style='font-size:8vw;'>&#8678;</span>-->
                <img id="errorimage12" src="image/bulb.png" style="width:6vw">
            </td>
            <td style="border:2px solid #000000;  ">
                <div id="errorbtn12" class="button" style="width:100% !important" onclick="playAudio('audio2','errorimage12')"></div>
            </td>
        </tr>
        <tr>
            <td style="border:2px solid #000000; ">
                13.
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
                <!--<span style='font-size:8vw;'>&#8678;</span>-->
                <img id="errorimage13" src="image/bulb.png" style="width:6vw">
            </td>
            <td style="border:2px solid #000000;  ">
                <div id="errorbtn13" class="button" style="width:100% !important" onclick="playAudio('audio2','errorimage13')"></div>
            </td>
        </tr>
        <tr>
            <td style="border:2px solid #000000; ">
                14.
            </td>
            <td style="border:2px solid #000000; ">
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
                <!--<span style='font-size:8vw;'>&#8678;</span>-->
                <img id="errorimage14" src="image/bulb.png" style="width:6vw">
            </td>
            <td style="border:2px solid #000000;  ">
                <div id="errorbtn14" class="button" style="width:100% !important" onclick="playAudio('audio2','errorimage14')"></div>
            </td>
        </tr>
        <tr>
            <td style="border:2px solid #000000; ">
                15.
            </td>
            <td style="border:2px solid #000000; ">
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
                <!--<span style='font-size:8vw;'>&#8678;</span>-->
                <img id="errorimage15" src="image/bulb.png" style="width:6vw">
            </td>
            <td style="border:2px solid #000000;  ">
                <div id="errorbtn15" class="button" style="width:100% !important" onclick="playAudio('audio2','errorimage15')"></div>
            </td>
        </tr>
        <tr>
            <td style="border:2px solid #000000; ">
                16.
            </td>
            <td style="border:2px solid #000000; ">
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
                
            </td>
            <td style="border:2px solid #000000; ">
                <!--<span style='font-size:8vw;'>&#8678;</span>-->
                <img id="errorimage16" src="image/bulb.png" style="width:6vw">
            </td>
            <td style="border:2px solid #000000;  ">
                <div id="errorbtn16" class="button" style="width:100% !important" onclick="playAudio('audio2','errorimage16')"></div>
            </td>
        </tr>
    </tbody></table>



    <script>
        // script for audio
        function playAudio(audioId,imageId) {
            var audio = document.getElementById(audioId);
            audio.play();

            // Get the image element
            var image = document.getElementById(imageId);
            // Change the src attribute of the image
            image.src = "image/bulb-red-rb.png";

            // Reset the image after 5 seconds
            setTimeout(function() {
        // Change the src attribute of the image back to its original
            image.src = "image/bulb.png";
            }, 1000); // 5000 milliseconds = 5 seconds
        }




        //script for popup
        function closePopup() {
            document.getElementById('popup').style.top = '-100%'; // Move the pop-up off-screen from the top
          }
          
          document.addEventListener('DOMContentLoaded', function() {
            // Animate the pop-up entry from the top when the page loads
            document.getElementById('popup').style.top = '50%';
          });


          
    </script>

</body>
</html>