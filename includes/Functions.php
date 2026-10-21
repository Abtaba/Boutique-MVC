<?php

function prix($n) {
    return number_format($n, 2, ',', ' ') . ' DH';
}

function e($texte) {
    return htmlspecialchars($texte ?? '');
}
