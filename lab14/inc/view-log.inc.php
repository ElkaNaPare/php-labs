<?php
$logFile = 'log/' . PATH_LOG;
if (file_exists($logFile)) {
  $lines = file($logFile);
  echo '<ul>';
  foreach ($lines as $line) {
    list($dt, $page, $ref) = explode('|', trim($line), 3);
    echo '<li>';
    echo date('d-m-Y H:i:s', (int) $dt), '<br />';
    echo htmlspecialchars($page), ' -&gt; ', htmlspecialchars($ref);
    echo '</li>';
  }
  echo '</ul>';
}
