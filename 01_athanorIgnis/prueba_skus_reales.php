<?php
// prueba_skus_reales.php - Versión simplificada
require_once 'athanorIgnis_normalizador_skus_V2.php';

echo "🧪 PRUEBA SKUS REALES\n";
echo "====================\n\n";

$skus = ['5624R164', '666601374P', '060470011EZA', '9092500003', '00105'];

foreach ($skus as $sku) {
    $norm = NormalizadorSkusV2::normalizar($sku);
    echo "$sku → $norm\n";
}