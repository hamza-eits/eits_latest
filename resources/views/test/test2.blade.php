<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Document</title>

    <style>
        /* Define the custom font */
        @font-face {
            font-family: "DejaVu Sans, sans-serif";
  
            src: url("fonts/DejaVuSans.ttf") format("truetype");
        }

        /* Apply the custom font to the body */
        body {
            font-family: "DejaVu Sans", sans-serif;
        }
    </style>
</head>
<body>
    @php
    $obj = new ArPHP\I18N\Arabic('Numbers');
       
    @endphp
   {{  $obj->int2str(1975) }}
</body>
</html>
