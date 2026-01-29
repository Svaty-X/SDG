<!DOCTYPE html>
<html>

<head>
    <style>

a:link {
  color: black;
  text-decoration: none;
}


a:visited {
  color: black;
}


a:hover {
  color: black;
  text-decoration: underline;
}


a:active {
  color: black;
} 

div:first-of-type {
    float: left;
    padding: 5px;
}

ul{
    display: inline-table;
    width: 100%;
}
    </style>
    <title>SimpleDocumentGenerator</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

    <body>
    <div>
        <img src="img/logo.png">
     </div>
     <div>
        <h1>SimpleDocumentGenerator</h1>
        <h2>Invoices and delivery notes</h2>
        <div>PHP contains functions to generating PDF files. This is only example.</div>
     </div>

<ul>
<b>Examples:</b>    
<li><a href="example.php?f=invoice&lang=SK" target="_blank">Invoice - SK</a></li>
<li><a href="example.php?f=invoice&lang=DE" target="_blank">Invoice - DE</a></li>
<li><a href="example.php?f=invoice&lang=CZ" target="_blank">Invoice - CZ</a></li>
<li><a href="example.php?f=invoice&lang=EN" target="_blank">Invoice - EN</a></li>

<li><a href="example.php?f=delivery&lang=SK" target="_blank">Delivery note - SK</a></li>
<li><a href="example.php?f=delivery&lang=DE" target="_blank">Delivery note- DE</a></li>
<li><a href="example.php?f=delivery&lang=CZ" target="_blank">Delivery note - CZ</a></li>
<li><a href="example.php?f=delivery&lang=EN" target="_blank">Delivery note - EN</a></li>
</ul>
       </body>

</html>