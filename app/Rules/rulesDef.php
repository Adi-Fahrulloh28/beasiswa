<?php
$penghasilan = ['rendah','sedang','tinggi'];
$tanggungan  = ['sedikit','sedang','banyak'];
$tempat      = ['milik','kontrak','numpang'];
$aset        = ['sedikit','sedang','banyak'];
$prioritas   = ['rendah','sedang','tinggi'];

$rulesDef = [];

foreach ($penghasilan as $p) {
    foreach ($tanggungan as $t) {
        foreach ($tempat as $tt) {
            foreach ($aset as $a) {
                foreach ($prioritas as $pr) {

                    $out = 'rendah'; // default

                    // aturan layak tinggi
                    if (
                        ($p == 'rendah' && $t == 'banyak' && $a == 'sedikit') ||
                        ($p == 'rendah' && $pr == 'tinggi') ||
                        ($t == 'banyak' && $pr == 'tinggi' && $a == 'sedikit')
                    ) {
                        $out = 'tinggi';
                    }
                    // aturan layak sedang
                    elseif (
                        ($p == 'sedang' && $t == 'sedang' && $a == 'sedang') ||
                        ($p == 'rendah' && $a == 'sedang') ||
                        ($p == 'sedang' && $pr == 'sedang')
                    ) {
                        $out = 'sedang';
                    }
                    // aturan layak rendah otomatis tetep 'rendah'

                    $rulesDef[] = [$p, $t, $tt, $a, $pr, $out];
                }
            }
        }
    }
}

return $rulesDef;
