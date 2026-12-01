<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.org/guides/onc/bhp/0.2.0/StructureDefinition-program-info.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.org/guides/onc/bhp/0.2.0/StructureDefinition-program-info.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.org/guides/onc/bhp/0.2.0/StructureDefinition-program-info.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.org/guides/onc/bhp/0.2.0/StructureDefinition-program-info.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.org/guides/onc/bhp/0.2.0/StructureDefinition-program-info.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.org/guides/onc/bhp/0.2.0/ig-technical_artifacts-artifacts-structuredefinition-program-info.html');
else 
  Redirect('https://fhir.org/guides/onc/bhp/0.2.0/StructureDefinition-program-info.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
