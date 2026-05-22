<!doctype html>
<head>
    <style>
        /* CSS comes here */
        body {
            font-family: arial;
        }
        button {
            padding:10px;
            background-color:#6a67ce;
            color: #FFFFFF;
            border: 0px;
            cursor:pointer;
            border-radius: 5px;
        }
        #output {
            background-color:#F9F9F9;
            padding:10px;
            width: 100%;
            margin-top:20px;
            line-height:30px;
        }
        .hide {
            display:none;
        }
        .show {
            display:block;
        }
    </style>
    <title>LAZZIZ</title>
</head>
<body>
<!--    <h2>JavaScript Speech to Text</h2>
    <p>Click on the below button and speak something...</p>-->

    <p><button type="button" onclick="runSpeechRecognition()">Speech to Text</button> &nbsp; <span id="action"></span></p>
    <div id="output" class="hide"></div>
    <script>
        /* JS comes here */
        function runSpeechRecognition() {
            // get output div reference
            var output = document.getElementById("output");
            // get action element reference
            var action = document.getElementById("action");
            // new speech recognition object
            var SpeechRecognition = SpeechRecognition || webkitSpeechRecognition;
            var recognition = new SpeechRecognition();

            // This runs when the speech recognition service starts
            recognition.onstart = function () {
                action.innerHTML = "<small>listening, please speak...</small>";
            };
            recognition.onspeechend = function () {
                action.innerHTML = "<small>stopped listening, hope you are done...</small>";
                recognition.stop();
            }
            // This runs when the speech recognition service returns result
            recognition.onresult = function (event) {
                var transcript = event.results[0][0].transcript;
                var confidence = event.results[0][0].confidence;
                output.innerHTML = "<b>Text:</b> " + transcript + "<br/> <b>Confidence:</b> " + confidence * 100 + "%";
                output.classList.remove("hide");
                document.getElementById("value").value = transcript;
                
                //var form = getElementById("btnsubmit");
                //form
                document.querySelector("#btnsubmit").click();
                
            };
            // start recognition
            recognition.start();
              output.innerHTML = "<b>value</b> " + transcript + "<br/> <b>Confidence:</b> ";
        }
    </script>
    <div>
        <form action="retrive.php" method="post" id="form">
        <input type="hidden" id="value" value="" name="speech" />
        <button type="submit" name="submit" id="btnsubmit" style="display:none;">Submit</button>
       
        </form>
    </div>
</body>
</html>