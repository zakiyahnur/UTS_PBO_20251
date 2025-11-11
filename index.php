<?php

require_once('./LuasLingkaran.php');

use App\Math\LuasLingkaran;

$Lingkaran = new LuasLingkaran(10);
$Lingkaran->tampil('roda');
LuasLingkaran::testing();