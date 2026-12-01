<?php
function Redirect($url)
{
  header('Location: ' . $url, true, 302);
  exit();
}

$accept = $_SERVER['HTTP_ACCEPT'];
if (strpos($accept, 'application/json+fhir') !== false)
  Redirect('https://fhir.org/guides/onc/bhp/0.2.0/ValueSet-mental-health-clinical-note-types.json2');
elseif (strpos($accept, 'application/fhir+json') !== false)
  Redirect('https://fhir.org/guides/onc/bhp/0.2.0/ValueSet-mental-health-clinical-note-types.json1');
elseif (strpos($accept, 'json') !== false)
  Redirect('https://fhir.org/guides/onc/bhp/0.2.0/ValueSet-mental-health-clinical-note-types.json');
elseif (strpos($accept, 'application/xml+fhir') !== false)
  Redirect('https://fhir.org/guides/onc/bhp/0.2.0/ValueSet-mental-health-clinical-note-types.xml2');
elseif (strpos($accept, 'application/fhir+xml') !== false)
  Redirect('https://fhir.org/guides/onc/bhp/0.2.0/ValueSet-mental-health-clinical-note-types.xml1');
elseif (strpos($accept, 'html') !== false)
  Redirect('https://fhir.org/guides/onc/bhp/0.2.0/ig-technical_artifacts-artifacts-valueset-mental-health-clinical-note-types.html');
else 
  Redirect('https://fhir.org/guides/onc/bhp/0.2.0/ValueSet-mental-health-clinical-note-types.xml');
?>
    
You should not be seeing this page. If you do, PHP has failed badly.
