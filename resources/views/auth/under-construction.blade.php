<!DOCTYPE html>
<html>
<head>
    <title>{{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans|Lato|Roboto:100,300,400" rel="stylesheet">
     <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <style type="text/css">
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            min-height: 100%;
            padding-top: 45%;
            text-align: center;
            font-family: sans-serif;
            font-size: 40px;
        }
        .title {
            font-family: 'Roboto', sans-serif;
            font-weight: 100;
            font-size: 40px;            
        }
        
        .message {
            font-family: 'Open+Sans', sans-serif;
            font-size: 25px;
        }
        @media only screen and (min-width : 500px) {
            body {
                padding-top: 25%;
            }
            .title {
                font-size: 60px;
            }
            .message {
                font-size: 20px;
            }

            .lower-logo {
              margin-top: 1rem !important; 
            }
 
        }
        /* Small Devices, Tablets */
        @media only screen and (min-width : 768px) {
            body {
                padding-top: 20%;
            }
        }
        /* Medium Devices, Desktops */
        @media only screen and (min-width : 992px) {
            body {
                padding-top: 10%;
            }
        }
        /* Large Devices, Wide Screens */
        @media only screen and (min-width : 1200px) {
            body {
                padding-top: 10%;                
            }

            .logo-row {
              margin-top: 3rem !important; 
            }
        }
    </style>
</head>
<body>
    <span class="title"> {{ config('app.name') }} </span>
    <br>
    <span class="message"> THIS PAGE IS UNDER MAINTENANCE </span>
    <br>
    <div class="row logo-row">
        <div class="col-md-3 offset-md-1"><img src='/assets/deped_logo.png' height="70px"></div>
        <div class="col-md-4 mt-1"><img src='/assets/usaid_white_bg.png' height="80px"></div>
        <div class="col-md-3 mt-1"><img src='/assets/rti_bg_white.jpg' height="60px"></div>
    </div>
    <div class="row logo-row lower-logo">
        <div class="col-md-3 offset-md-1"><img src='/assets/taf_white_bg1.png' height="80px"></div>
        <div class="col-md-4 mt-1"><img src='/assets/sil_white_bg.png' height="50px"></div>
        <div class="col-md-3 mt-1"><img src='/assets/fsu_white_bg.png' height="70px"></div>
    </div>

</body>
</html>