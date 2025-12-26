<?php 
require_once 'auth-check.php'; 
ECHO est  activado.
class AthanorLogger { 
    static function log(\$accion, \$detalles = '') { 
        \$logFile = 'logs/athanor_' . date('Y-m-d') . '.log'; 
