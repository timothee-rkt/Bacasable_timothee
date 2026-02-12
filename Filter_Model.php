<?php

class Filter
{
    public function filterInput($input)
    {
        // Cette fonction permet de nettoyer et valider une entrée de type string sans la conversion utf8
        $input = str_replace("'", "''", $input);
        return $input;
    }

    public function convertOutput($output)
    {
        // Cette fonction permet de convertir une chaîne de caractères de ISO-8859-1 à UTF-8
        return mb_convert_encoding($output, 'UTF-8', 'ISO-8859-1');
    }
      public function filterAndConvertInput($input)
    {
      $input = str_replace("'", "''", $input);
      $input = mb_convert_encoding($input, 'ISO-8859-1', 'UTF-8');
      return $input;
    }
}
