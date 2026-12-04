<?php
  // #: The imprint applies to the whole website and has moved. The anchor of the address is kept by the browser.
  $query = isset($_SERVER['QUERY_STRING']) && $_SERVER['QUERY_STRING'] !== '' ? '?'.$_SERVER['QUERY_STRING'] : '';
  header('Location: ../New-Soul-Of-Science-Project/Impressum_de.php'.$query, true, 301);
  exit;
