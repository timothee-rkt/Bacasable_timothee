<?php

    $odbc_sidre7 = odbc_connect("Driver={SQL Server};Server=servdata3;Database=BSI;CharacterSet=UTF-8", "admin_sql", "bddsd!s77") or die("Erreur : Could Not Connect to ODBC Database bsi - sidre7!");
    
 function odbc_sidre7_prod()
{
    $odbc_sidre7 = odbc_connect("Driver={SQL Server};Server=servdata3;Database=BSI;", "admin_sql", "bddsd!s77") or die("Could Not Connect to ODBC Database bsi - sidre7!");
    return ($odbc_sidre7);
}
?>