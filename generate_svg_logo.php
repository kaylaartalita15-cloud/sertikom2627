<?php
// Buat logo admin emerald luxury HD transparan
// Kita gunakan text SVG atau generate icon daun SVG + typography bersih elegan
$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 240 70" width="240" height="70">
  <defs>
    <linearGradient id="leafGrad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#4ADE80" />
      <stop offset="100%" stop-color="#15803D" />
    </linearGradient>
  </defs>
  <!-- Daun Ikon -->
  <g transform="translate(10, 8)">
    <!-- Daun Kiri -->
    <path d="M 22 26 C 12 24, 6 12, 12 4 C 18 -2, 28 6, 26 24 Z" fill="url(#leafGrad)" />
    <!-- Daun Tengah Atas -->
    <path d="M 27 24 C 27 10, 36 2, 42 6 C 48 12, 44 24, 29 26 Z" fill="#4ADE80" />
    <!-- Daun Kanan -->
    <path d="M 29 27 C 40 24, 52 32, 48 40 C 42 48, 30 40, 27 29 Z" fill="url(#leafGrad)" />
    <!-- Batang kecil -->
    <path d="M 26 26 Q 22 42, 16 48" stroke="#E5A93C" stroke-width="2.5" fill="none" stroke-linecap="round" />
  </g>
  <!-- Teks Brand The Nice Park Rumpin -->
  <text x="68" y="32" font-family="Plus Jakarta Sans, sans-serif" font-weight="900" font-size="18" fill="#FFFFFF" letter-spacing="-0.2">
    Nice Park
  </text>
  <text x="69" y="48" font-family="Plus Jakarta Sans, sans-serif" font-weight="700" font-size="10.5" fill="#4ADE80" letter-spacing="2.5">
    RUMPIN
  </text>
</svg>';

file_put_contents('public/images/nice_park_logo_admin_hd.svg', $svg);
echo "SVG logo generated successfully.\n";
